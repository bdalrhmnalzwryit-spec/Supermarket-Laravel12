@extends('layouts.app')
@section('title','���������')
@section('content')<div class="page-head"><div><h1>���������</h1><div class="muted">����� �������� ������ �������</div></div><a class="btn" href="{{ route('purchases.create') }}">+ ����� �������</a></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>��� ��������</th><th>�������</th><th>������</th><th>��������</th><th>�������</th><th>������</th></tr></thead><tbody>
@forelse($purchases as $purchase)<tr><td><strong>{{ $purchase->invoice_number }}</strong></td><td>{{ $purchase->purchased_at->format('Y-m-d H:i') }}</td><td>{{ $purchase->supplier?->name ?? '�' }}</td><td>{{ number_format($purchase->total,2) }}</td><td>{{ number_format($purchase->paid_amount,2) }}</td><td><span class="badge {{ $purchase->payment_status==='paid'?'good':'warn' }}">{{ ['paid'=>'������','partial'=>'�����','unpaid'=>'��� ������'][$purchase->payment_status] }}</span></td></tr>
@empty<tr><td colspan="6" class="empty">�� ���� ������� ����� ���.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $purchases->links() }}</div></div>
@endsection
