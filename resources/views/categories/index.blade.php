@extends('layouts.app')
@section('title', 'الأقسام')
@section('content')
<div class="page-head"><div><h1>الأقسام</h1><div class="muted">تنظيم المنتجات حسب أقسام المتجر.</div></div><a class="btn" href="{{ route('categories.create') }}">+ إضافة قسم</a></div>
<div class="card"><form method="get" action="{{ route('categories.index') }}" class="toolbar"><input name="q" value="{{ request('q') }}" placeholder="ابحث عن قسم" aria-label="بحث عن قسم"><button class="btn" type="submit">بحث</button><a class="btn secondary" href="{{ route('categories.index') }}">مسح</a></form>
<div class="table-wrap"><table><thead><tr><th>#</th><th>اسم القسم</th><th>عدد المنتجات</th><th>الوصف</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($categories as $category)<tr><td>{{ $category->id }}</td><td><strong>{{ $category->name }}</strong></td><td>{{ $category->products_count }}</td><td>{{ $category->description ?: '—' }}</td><td><div class="toolbar"><a class="btn secondary" href="{{ route('categories.edit',$category) }}">تعديل</a><form method="post" action="{{ route('categories.destroy',$category) }}" onsubmit="return confirm('سيُزال ارتباط المنتجات بالقسم. هل تريد المتابعة؟')">@csrf @method('DELETE')<button class="btn danger" type="submit">حذف</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty">لا توجد أقسام مطابقة.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $categories->links() }}</div></div>
@endsection