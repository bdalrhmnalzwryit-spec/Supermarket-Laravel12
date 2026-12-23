@extends('layouts.app')
@section('title', 'الموردون')
@section('content')
<div class="page-head"><div><h1>الموردون</h1><div class="muted">بيانات التواصل مع موردي المتجر.</div></div><a class="btn" href="{{ route('suppliers.create') }}">+ إضافة مورد</a></div>
<div class="card"><form method="get" action="{{ route('suppliers.index') }}" class="toolbar"><input name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو رقم الهاتف" aria-label="بحث عن مورد"><button class="btn" type="submit">بحث</button><a class="btn secondary" href="{{ route('suppliers.index') }}">مسح</a></form>
<div class="table-wrap"><table><thead><tr><th>اسم المورد</th><th>الهاتف</th><th>البريد الإلكتروني</th><th>العنوان</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($suppliers as $supplier)<tr><td><strong>{{ $supplier->name }}</strong></td><td>{{ $supplier->phone ?? '—' }}</td><td>{{ $supplier->email ?? '—' }}</td><td>{{ $supplier->address ?? '—' }}</td><td><div class="toolbar"><a class="btn secondary" href="{{ route('suppliers.edit',$supplier) }}">تعديل</a><form method="post" action="{{ route('suppliers.destroy',$supplier) }}" onsubmit="return confirm('هل تريد حذف المورد؟')">@csrf @method('DELETE')<button class="btn danger" type="submit">حذف</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty">لا يوجد موردون مطابقون.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $suppliers->links() }}</div></div>
@endsection