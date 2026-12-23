<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Product, Sale};
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SaleController extends Controller
{
    public function index(): View
    {
        $sales = Sale::with('customer')->latest('sold_at')->paginate(15);
        return view('sales.index', compact('sales'));
    }
    public function create(): View
    {
        $products = Product::where('is_active', true)->where('quantity', '>', 0)->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        return view('sales.create', compact('products', 'customers'));
    }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1', 'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0', 'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer', 'notes' => 'nullable|string|max:1000',
        ]);

        $sale = DB::transaction(function () use ($data) {
            $requested = collect($data['items'])->groupBy('product_id')->map(fn ($rows) => $rows->sum('quantity'));
            $products = Product::whereIn('id', $requested->keys())->lockForUpdate()->get()->keyBy('id');
            foreach ($requested as $productId => $qty) {
                $product = $products->get($productId);
                if (!$product || !$product->is_active || $product->quantity < $qty) {
                    throw ValidationException::withMessages(['items' => 'الكمية المطلوبة غير متوفرة لأحد المنتجات. حدّث الصفحة وتحقق من المخزون.']);
                }
            }
            $subtotal = 0;
            $lines = [];
            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                $qty = (int) $item['quantity'];
                $price = (float) $product->selling_price;
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;
                $lines[] = ['product' => $product, 'quantity' => $qty, 'price' => $price, 'total' => $lineTotal];
            }
            $discount = (float) ($data['discount'] ?? 0);
            if ($discount > $subtotal) throw ValidationException::withMessages(['discount' => 'لا يمكن أن يتجاوز الخصم إجمالي الفاتورة.']);
            $total = $subtotal - $discount;
            $paidInput = (float) $data['paid_amount'];
            $paid = min($paidInput, $total);
            $status = $paid >= $total ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');
            $sale = Sale::create([
                'invoice_number' => 'SAL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'customer_id' => $data['customer_id'] ?? null, 'subtotal' => $subtotal, 'discount' => $discount,
                'total' => $total, 'paid_amount' => $paid, 'change_amount' => max(0, $paidInput - $total),
                'payment_method' => $data['payment_method'], 'payment_status' => $status,
                'notes' => $data['notes'] ?? null, 'sold_at' => now(),
            ]);
            foreach ($lines as $line) {
                $sale->items()->create([
                    'product_id' => $line['product']->id, 'product_name' => $line['product']->name,
                    'quantity' => $line['quantity'], 'unit_price' => $line['price'], 'total' => $line['total'],
                ]);
                $line['product']->decrement('quantity', $line['quantity']);
                InventoryMovement::create([
                    'product_id' => $line['product']->id, 'user_id' => auth()->id(),
                    'movement_type' => 'sale', 'direction' => 'out', 'quantity' => $line['quantity'],
                    'reason' => 'بيع ' . $sale->invoice_number, 'reference_type' => 'sale', 'reference_id' => $sale->id,
                ]);
            }
            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'تم تسجيل عملية البيع وتحديث المخزون.');
    }
    public function show(Sale $sale): View
    {
        $sale->load(['customer', 'items']);
        return view('sales.show', compact('sale'));
    }
}
