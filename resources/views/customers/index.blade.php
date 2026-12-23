@extends('layouts.app')
@section('title', 'العملاء')
@section('content')
<div class="page-head"><div><h1>العملاء</h1><div class="muted">بيانات العملاء وسجل التواصل.</div></div><a class="btn" href="{{ route('customers.create') }}">+ إضافة عميل</a></div>
<div class="card"><form method="get" action="{{ route('customers.index') }}" class="toolbar"><input name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو رقم الهاتف" aria-label="بحث عن عميل"><button class="btn" type="submit">بحث</button><a class="btn secondary" href="{{ route('customers.index') }}">مسح</a></form>
<div class="table-wrap"><table><thead><tr><th>اسم العميل</th><th>الهاتف</th><th>البريد الإلكتروني</th><th>العنوان</th><th>الإجراءات</th></tr></thead><tbody>
@forelse($customers as $customer)<tr><td><strong>{{ $customer->name }}</strong></td><td>{{ $customer->phone ?? '—' }}</td><td>{{ $customer->email ?? '—' }}</td><td>{{ $customer->address ?? '—' }}</td><td><div class="toolbar"><a class="btn secondary" href="{{ route('customers.edit',$customer) }}">تعديل</a><form method="post" action="{{ route('customers.destroy',$customer) }}" onsubmit="return confirm('هل تريد حذف العميل؟')">@csrf @method('DELETE')<button class="btn danger" type="submit">حذف</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty">لا يوجد عملاء مطابقون.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $customers->links() }}</div></div>
@endsection