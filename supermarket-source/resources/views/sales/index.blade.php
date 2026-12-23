@extends('layouts.app')
@section('title','��������')
@section('content')<div class="page-head"><div><h1>��������</h1><div class="muted">������ ����� �������</div></div><a class="btn" href="{{ route('sales.create') }}">+ ����� ���</a></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>��� ��������</th><th>�������</th><th>������</th><th>��������</th><th>�������</th><th>������</th><th></th></tr></thead><tbody>
@forelse($sales as $sale)<tr><td><strong>{{ $sale->invoice_number }}</strong></td><td>{{ $sale->sold_at->format('Y-m-d H:i') }}</td><td>{{ $sale->customer?->name ?? '���� ����' }}</td><td>{{ number_format($sale->total,2) }}</td><td>{{ number_format($sale->paid_amount,2) }}</td><td><span class="badge {{ $sale->payment_status==='paid'?'good':'warn' }}">{{ ['paid'=>'������','partial'=>'�����','unpaid'=>'��� ������'][$sale->payment_status] }}</span></td><td><a class="btn small secondary" href="{{ route('sales.show',$sale) }}">��������</a></td></tr>
@empty<tr><td colspan="7" class="empty">�� ���� ������ ���.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $sales->links() }}</div></div>
@endsection
