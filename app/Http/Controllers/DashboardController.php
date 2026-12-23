<?php

namespace App\Http\Controllers;

use App\Models\{Category, Customer, Product, Purchase, Sale, Supplier};
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todaySales = Sale::whereDate('sold_at', today())->sum('total');
        $monthSales = Sale::whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total');
        $todayPurchases = Purchase::whereDate('purchased_at', today())->sum('total');
        $lowStock = Product::whereColumn('quantity', '<=', 'min_stock')->count();
        $stats = [
            'products' => Product::count(), 'categories' => Category::count(),
            'customers' => Customer::count(), 'suppliers' => Supplier::count(),
            'today_sales' => $todaySales, 'month_sales' => $monthSales, 'today_purchases' => $todayPurchases,
            'low_stock' => $lowStock,
        ];
        $recentSales = Sale::with('customer')->latest('sold_at')->take(7)->get();
        $lowStockProducts = Product::with('category')->whereColumn('quantity', '<=', 'min_stock')->orderBy('quantity')->take(7)->get();
        return view('dashboard', compact('stats', 'recentSales', 'lowStockProducts'));
    }
}
