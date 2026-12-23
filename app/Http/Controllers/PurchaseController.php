<?php

namespace App\Http\Controllers;

use App\Models\{Product, Purchase, Supplier};
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PurchaseController extends Controller
{
    public function index(): View
    {
        $purchases = Purchase::with('supplier')->latest('purchased_at')->paginate(15);
        return view('purchases.index', compact('purchases'));
    }
    public function create(): View
    {
        $products = Product::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        return view('purchases.create', compact('products', 'suppliers'));
    }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => 'nullable|exists:suppliers,id', 'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id', 'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0', 'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0', 'notes' => 'nullable|string|max:1000',
        ]);
        $purchase = DB::transaction(function () use ($data) {
            $requested = collect($data['items'])->groupBy('product_id')->map(fn ($rows) => $rows->sum('quantity'));
            $products = Product::whereIn('id', $requested->keys())->lockForUpdate()->get()->keyBy('id');
            $subtotal = 0; $lines = [];
            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                $qty = (int) $item['quantity']; $cost = (float) $item['unit_cost']; $lineTotal = $qty * $cost;
                $subtotal += $lineTotal;
                $lines[] = ['product' => $product, 'quantity' => $qty, 'cost' => $cost, 'total' => $lineTotal];
            }
            $discount = (float) ($data['discount'] ?? 0);
            if ($discount > $subtotal) throw ValidationException::withMessages(['discount' => 'لا يمكن أن يتجاوز الخصم إجمالي الفاتورة.']);
            $total = $subtotal - $discount; $paid = min((float) $data['paid_amount'], $total);
            $status = $paid >= $total ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');
            $purchase = Purchase::create([
                'invoice_number' => 'PUR-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'supplier_id' => $data['supplier_id'] ?? null, 'subtotal' => $subtotal, 'discount' => $discount,
                'total' => $total, 'paid_amount' => $paid, 'payment_status' => $status,
                'notes' => $data['notes'] ?? null, 'purchased_at' => now(),
            ]);
            foreach ($lines as $line) {
                $purchase->items()->create([
                    'product_id' => $line['product']->id, 'product_name' => $line['product']->name,
                    'quantity' => $line['quantity'], 'unit_cost' => $line['cost'], 'total' => $line['total'],
                ]);
                $line['product']->increment('quantity', $line['quantity']);
                $line['product']->update(['cost_price' => $line['cost']]);
                InventoryMovement::create([
                    'product_id' => $line['product']->id, 'user_id' => auth()->id(),
                    'movement_type' => 'purchase', 'direction' => 'in', 'quantity' => $line['quantity'],
                    'reason' => 'شراء ' . $purchase->invoice_number, 'reference_type' => 'purchase', 'reference_id' => $purchase->id,
                ]);
            }
            return $purchase;
        });
        return redirect()->route('purchases.index')->with('success', 'تم حفظ فاتورة الشراء وتحديث المخزون. رقم الفاتورة: ' . $purchase->invoice_number);
    }
}
