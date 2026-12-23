@extends('layouts.app')
@section('title', '���� ������')
@section('content')
<div class="page-head"><div><h1>���� ������</h1><div class="muted">���� ���� ������ �����</div></div><a class="btn" href="{{ route('sales.create') }}">+ ����� ��� �����</a></div>
<div class="grid">
    <div class="card"><div class="stat-label">������ �������� <span class="stat-icon">??</span></div><div class="stat-value">{{ number_format($stats['products']) }}</div><div class="muted">{{ $stats['categories'] }} ���</div></div>
    <div class="card"><div class="stat-label">������ ����� <span class="stat-icon">??</span></div><div class="stat-value">{{ number_format($stats['today_sales'], 2) }}</div><div class="muted">������� �������</div></div>
    <div class="card"><div class="stat-label">������� ����� <span class="stat-icon">??</span></div><div class="stat-value">{{ number_format($stats['today_purchases'], 2) }}</div><div class="muted">���� ������ ������</div></div>
    <div class="card"><div class="stat-label">������ ������ ������� <span class="stat-icon">??</span></div><div class="stat-value">{{ number_format($stats['low_stock']) }}</div><div class="muted">�� {{ $stats['products'] }} ����</div></div>
</div>
<div class="grid two">
    <section class="card"><div class="page-head"><h2 style="font-size:16px;margin:0">��� ��������</h2><a href="{{ route('sales.index') }}">��� ���� ?</a></div>
        <div class="table-wrap"><table><thead><tr><th>��������</th><th>������</th><th>��������</th><th>������</th></tr></thead><tbody>
        @forelse($recentSales as $sale)<tr><td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a></td><td>{{ $sale->customer?->name ?? '���� ����' }}</td><td>{{ number_format($sale->total,2) }}</td><td><span class="badge {{ $sale->payment_status==='paid'?'good':'warn' }}">{{ ['paid'=>'������','partial'=>'�����','unpaid'=>'��� ������'][$sale->payment_status] }}</span></td></tr>
        @empty<tr><td colspan="4" class="empty">�� ���� ������ ����� ���.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="card"><div class="page-head"><h2 style="font-size:16px;margin:0">������� �������</h2><a href="{{ route('products.index') }}">����� �������� ?</a></div>
        <div class="table-wrap"><table><thead><tr><th>������</th><th>�����</th><th>�������</th><th>���� ������</th></tr></thead><tbody>
        @forelse($lowStockProducts as $product)<tr><td>{{ $product->name }}</td><td>{{ $product->category?->name ?? '�' }}</td><td><span class="badge danger">{{ $product->quantity }}</span></td><td>{{ $product->min_stock }}</td></tr>
        @empty<tr><td colspan="4" class="empty">�� ���� ������� ����� ������ ??</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
<div class="card"><strong>�������� �����</strong><div class="toolbar" style="margin-top:12px"><a class="btn" href="{{ route('products.create') }}">+ ����� ����</a><a class="btn secondary" href="{{ route('purchases.create') }}">+ ����� �������</a><a class="btn secondary" href="{{ route('customers.create') }}">+ ����� ����</a><a class="btn secondary" href="{{ route('reports.index') }}">?? ��������</a></div></div>
@endsection
