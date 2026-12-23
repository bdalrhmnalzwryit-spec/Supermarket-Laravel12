@extends('layouts.app')
@section('title', 'المبيعات')
@section('content')
<div class="page-head"><div><h1>المبيعات</h1><div class="muted">سجل فواتير البيع المسجلة.</div></div>@if(in_array(auth()->user()->role,['admin','cashier'],true))<a class="btn" href="{{ route('sales.create') }}">+ عملية بيع</a>@endif</div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>رقم الفاتورة</th><th>التاريخ</th><th>العميل</th><th>الإجمالي</th><th>المدفوع</th><th>الحالة</th><th>التفاصيل</th></tr></thead><tbody>
@forelse($sales as $sale)<tr><td><strong>{{ $sale->invoice_number }}</strong></td><td>{{ $sale->sold_at->format('Y-m-d H:i') }}</td><td>{{ $sale->customer?->name ?? 'عميل نقدي' }}</td><td>{{ number_format($sale->total,2) }}</td><td>{{ number_format($sale->paid_amount,2) }}</td><td><span class="badge {{ $sale->payment_status === 'paid' ? 'good' : 'warn' }}">{{ ['paid'=>'مدفوعة','partial'=>'مدفوعة جزئياً','unpaid'=>'غير مدفوعة'][$sale->payment_status] ?? 'غير محدد' }}</span></td><td><a class="btn secondary" href="{{ route('sales.show',$sale) }}">عرض الفاتورة</a></td></tr>
@empty<tr><td colspan="7" class="empty">لا توجد فواتير بيع مسجلة.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $sales->links() }}</div></div>
@endsection