@extends('layouts.app')
@section('title', 'المنتجات')
@section('content')
<div class="page-head"><div><h1>المنتجات</h1><div class="muted">إدارة بيانات المنتجات وأسعارها ومستويات المخزون.</div></div><a class="btn" href="{{ route('products.create') }}">+ إضافة منتج</a></div>
<div class="card">
<form method="get" action="{{ route('products.index') }}" class="toolbar">
<input name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو SKU أو الباركود" aria-label="بحث عن منتج">
<select name="category_id" aria-label="تصفية حسب القسم"><option value="">كل الأقسام</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select>
<button class="btn" type="submit">بحث</button><a class="btn secondary" href="{{ route('products.index') }}">مسح</a>
</form>
<div class="table-wrap"><table><thead><tr><th>المنتج</th><th>القسم</th><th>SKU</th><th>سعر الشراء</th><th>سعر البيع</th><th>المخزون</th><th>الحالة</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($products as $product)<tr>
<td><strong>{{ $product->name }}</strong><div class="muted">{{ $product->barcode ?? 'بدون باركود' }}</div></td><td>{{ $product->category?->name ?? 'بدون قسم' }}</td><td>{{ $product->sku ?? '—' }}</td><td>{{ number_format($product->cost_price,2) }}</td><td>{{ number_format($product->selling_price,2) }}</td><td>{{ $product->quantity }} {{ $product->unit }}</td>
<td><span class="badge {{ !$product->is_active ? 'danger' : ($product->isLowStock() ? 'warn' : 'good') }}">{{ !$product->is_active ? 'غير نشط' : ($product->isLowStock() ? 'مخزون منخفض' : 'نشط') }}</span></td>
<td><div class="toolbar"><a class="btn secondary" href="{{ route('products.edit',$product) }}">تعديل</a><form method="post" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('هل تريد حذف هذا المنتج؟')">@csrf @method('DELETE')<button class="btn danger" type="submit">حذف</button></form></div></td>
</tr>@empty<tr><td colspan="8" class="empty">لا توجد منتجات مطابقة.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $products->links() }}</div></div>
@endsection