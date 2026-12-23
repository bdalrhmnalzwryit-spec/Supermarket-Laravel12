@extends('layouts.app')
@section('title', 'لوحة التحكم')
@section('content')
<div class="page-head"><div><h1>لوحة التحكم</h1><div class="muted">ملخص النشاط والمخزون في المتجر</div></div>@if(in_array(auth()->user()->role, ['admin', 'cashier'], true))<a class="btn" href="{{ route('sales.create') }}">بدء عملية بيع</a>@endif</div>
<div class="grid">
<div class="card"><div class="stat-label">المنتجات</div><div class="stat-value">{{ number_format($stats['products']) }}</div><div class="muted">{{ $stats['categories'] }} قسم</div></div>
<div class="card"><div class="stat-label">مبيعات اليوم</div><div class="stat-value">{{ number_format($stats['today_sales'], 2) }}</div></div>
<div class="card"><div class="stat-label">مبيعات الشهر</div><div class="stat-value">{{ number_format($stats['month_sales'], 2) }}</div></div>
<div class="card"><div class="stat-label">مشتريات اليوم</div><div class="stat-value">{{ number_format($stats['today_purchases'], 2) }}</div></div>
<div class="card"><div class="stat-label">منتجات منخفضة المخزون</div><div class="stat-value">{{ number_format($stats['low_stock']) }}</div></div>
<div class="card"><div class="stat-label">العملاء</div><div class="stat-value">{{ number_format($stats['customers']) }}</div></div>
<div class="card"><div class="stat-label">الموردون</div><div class="stat-value">{{ number_format($stats['suppliers']) }}</div></div>
</div>
<div class="grid two">
<section class="card"><div class="page-head"><h2>آخر المبيعات</h2><a href="{{ route('sales.index') }}">عرض الكل</a></div><div class="table-wrap"><table><thead><tr><th>رقم الفاتورة</th><th>العميل</th><th>الإجمالي</th><th>التاريخ</th></tr></thead><tbody>
@forelse($recentSales as $sale)<tr><td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a></td><td>{{ $sale->customer?->name ?? 'عميل نقدي' }}</td><td>{{ number_format($sale->total, 2) }}</td><td>{{ $sale->sold_at->format('Y-m-d H:i') }}</td></tr>@empty<tr><td colspan="4" class="muted">لا توجد مبيعات بعد.</td></tr>@endforelse
</tbody></table></div></section>
<section class="card"><div class="page-head"><h2>تنبيهات المخزون</h2><a href="{{ route('products.index') }}">المنتجات</a></div><div class="table-wrap"><table><thead><tr><th>المنتج</th><th>القسم</th><th>المتوفر</th><th>حد التنبيه</th></tr></thead><tbody>
@forelse($lowStockProducts as $product)<tr><td>{{ $product->name }}</td><td>{{ $product->category?->name ?? '—' }}</td><td>{{ $product->quantity }}</td><td>{{ $product->min_stock }}</td></tr>@empty<tr><td colspan="4" class="muted">لا توجد منتجات منخفضة المخزون.</td></tr>@endforelse
</tbody></table></div></section>
</div>
@endsection
