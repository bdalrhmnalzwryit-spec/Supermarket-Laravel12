<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','لوحة إدارة السوبرماركت') | سوبرماركت</title>
<style>
:root{--green:#16794b;--dark:#18352a;--muted:#718078;--line:#e5ece8;--bg:#f5f8f6}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:#23352c;font-family:Tahoma,Arial,sans-serif;font-size:14px;line-height:1.65}a{color:var(--green);text-decoration:none}.topbar{background:#fff;border-bottom:1px solid var(--line);padding:12px 20px;display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;position:sticky;top:0;z-index:10}.brand{font-weight:800;color:var(--dark);font-size:18px}.nav{display:flex;gap:5px;flex-wrap:wrap}.nav a{padding:7px 9px;border-radius:8px;color:#53645b;font-weight:600}.nav a.active,.nav a:hover{background:#e9f6ef;color:var(--green)}.container{max-width:1250px;margin:24px auto;padding:0 18px}.page-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px}.page-head h1{font-size:23px;margin:0;color:var(--dark)}.muted{color:var(--muted)}.grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.grid.two{grid-template-columns:repeat(2,minmax(0,1fr))}.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;box-shadow:0 3px 12px #15362709;margin-bottom:16px}.stat-label{color:var(--muted)}.stat-value{font-weight:800;font-size:25px;color:var(--dark);margin-top:5px}.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:9px;padding:9px 14px;background:var(--green);color:#fff;font-weight:700;font-family:inherit;cursor:pointer}.btn.secondary{background:#edf3ef;color:#365246}.btn.danger{background:#fff0ef;color:#b42318}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;white-space:nowrap}th,td{padding:10px;text-align:right;border-bottom:1px solid var(--line)}th{color:#63736a;background:#f8faf9;font-size:12px}input,select,textarea{width:100%;border:1px solid #d9e3dd;border-radius:9px;padding:10px;background:#fff;color:#24362d;font-family:inherit}label{display:block;font-weight:700;margin:0 0 6px}.field{margin-bottom:14px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.alert{padding:11px 14px;border-radius:10px;margin-bottom:14px}.alert.success{background:#eaf7ef;color:#17633c}.alert.error{background:#fff0ef;color:#a52b22}.errors{color:#b42318}.toolbar{display:flex;gap:8px;flex-wrap:wrap}.footer{text-align:center;padding:20px;color:#89978f;font-size:12px}@media(max-width:850px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.topbar{position:static}}@media(max-width:560px){.grid,.grid.two,.form-grid{grid-template-columns:1fr}.container{padding:0 11px}.topbar{padding:10px}}
</style>@stack('styles')
</head><body>
<header class="topbar no-print"><a class="brand" href="{{ route('dashboard') }}">🛒 سوبرماركت <small class="muted">| نظام الإدارة</small></a>
<nav class="nav">
<a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">الرئيسية</a>
@if(in_array(auth()->user()->role, ['admin', 'stock_manager'], true))
<a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">المنتجات</a>
<a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">الأقسام</a>
<a class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">الموردون</a>
@endif
@if(in_array(auth()->user()->role, ['admin', 'cashier', 'accountant'], true))
<a class="{{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">المبيعات</a>
@endif
@if(in_array(auth()->user()->role, ['admin', 'stock_manager', 'accountant'], true))
<a class="{{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}">المشتريات</a>
@endif
@if(in_array(auth()->user()->role, ['admin', 'cashier'], true))
<a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">العملاء</a>
@endif
@if(in_array(auth()->user()->role, ['admin', 'accountant'], true))
<a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">التقارير</a>
@endif
</nav><div class="toolbar"><span class="muted">{{ auth()->user()->name }} — {{ ['admin' => 'مدير', 'cashier' => 'كاشير', 'stock_manager' => 'مسؤول المخزون', 'accountant' => 'محاسب'][auth()->user()->role] ?? auth()->user()->role }}</span><form method="post" action="{{ route('logout') }}">@csrf<button class="btn secondary" type="submit">خروج</button></form></div></header>
<main class="container">@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif @if($errors->any())<div class="alert error"><strong>يرجى مراجعة البيانات:</strong><ul class="errors">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif @yield('content')</main>
<footer class="footer">نظام إدارة السوبرماركت — Laravel 12</footer>@stack('scripts')
</body></html>
