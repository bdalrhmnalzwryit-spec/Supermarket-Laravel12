<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%")->orWhere('barcode', 'like', "%{$term}%")))
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->latest()->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('products.index', compact('products', 'categories'));
    }
    public function create(): View { $categories = Category::orderBy('name')->get(); return view('products.create', compact('categories')); }
    public function store(Request $request): RedirectResponse
    {
        Product::create($this->validated($request));
        return redirect()->route('products.index')->with('success', '��� ����� ������ �����.');
    }
    public function edit(Product $product): View { $categories = Category::orderBy('name')->get(); return view('products.edit', compact('product', 'categories')); }
    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));
        return redirect()->route('products.index')->with('success', '�� ����� ������ �����.');
    }
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->saleItems()->exists() || $product->purchaseItems()->exists()) {
            return back()->with('error', '�� ���� ��� ���� �� ������ �����. ����� ������ �� ���� �������.');
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', '�� ��� ������.');
    }
    private function validated(Request $request, ?Product $product = null): array
    {
        $id = $product?->id;
        return $request->validate([
            'category_id' => 'nullable|exists:categories,id', 'name' => 'required|string|max:180',
            'sku' => 'nullable|string|max:80|unique:products,sku' . ($id ? ',' . $id : ''),
            'barcode' => 'nullable|string|max:100|unique:products,barcode' . ($id ? ',' . $id : ''),
            'unit' => 'required|string|max:30', 'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0', 'quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0', 'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
