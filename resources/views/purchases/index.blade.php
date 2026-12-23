@extends('layouts.app')
@section('title', 'المشتريات')
@section('content')
<div class="page-head">
    <div><h1>المشتريات</h1><div class="muted">متابعة فواتير الشراء والمدفوعات المسجلة</div></div>
    <a class="btn" href="{{ route('purchases.create') }}">+ فاتورة مشتريات</a>
</div>
<div class="card">
    <div class="table-wrap"><table>
        <thead><tr><th>رقم الفاتورة</th><th>التاريخ</th><th>المورد</th><th>الإجمالي</th><th>المدفوع</th><th>حالة الدفع</th></tr></thead>
        <tbody>
        @forelse($purchases as $purchase)
            <tr>
                <td><strong>{{ $purchase->invoice_number }}</strong></td>
                <td>{{ $purchase->purchased_at->format('Y-m-d H:i') }}</td>
                <td>{{ $purchase->supplier?->name ?? 'غير محدد' }}</td>
                <td>{{ number_format($purchase->total, 2) }}</td>
                <td>{{ number_format($purchase->paid_amount, 2) }}</td>
                <td><span class="badge {{ $purchase->payment_status === 'paid' ? 'good' : 'warn' }}">{{ ['paid' => 'مدفوعة', 'partial' => 'مدفوعة جزئياً', 'unpaid' => 'غير مدفوعة'][$purchase->payment_status] ?? 'غير محدد' }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">لا توجد فواتير مشتريات مسجلة حتى الآن.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="pagination">{{ $purchases->links() }}</div>
</div>
@endsection