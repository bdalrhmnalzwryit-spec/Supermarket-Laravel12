@extends('layouts.app')
@section('title','��������')
@section('content')
<div class="page-head"><div><h1>��������</h1><div class="muted">����� ������ ��������</div></div><a class="btn" href="{{ route('suppliers.create') }}">+ �����</a></div>
<div class="card"><div class="toolbar" style="margin-bottom:14px"><form method="GET"><input name="q" value="{{ request('q') }}" placeholder="��� ������ �� ������"><button class="btn secondary">���</button></form></div>
<div class="table-wrap"><table><thead><tr><th>�����</th><th>������</th><th>������</th><th>�������</th><th>���������</th></tr></thead><tbody>
@forelse($suppliers as $supplier)<tr><td><strong>{{ $supplier->name }}</strong></td><td>{{ $supplier->phone ?: '�' }}</td><td>{{ $supplier->email ?: '�' }}</td><td>{{ $supplier->address ?: '�' }}</td><td><div class="actions"><a class="btn small secondary" href="{{ route('suppliers.edit',$supplier) }}">�����</a><form class="inline" method="POST" action="{{ route('suppliers.destroy',$supplier) }}" onsubmit="return confirm('�� ���� ��� �����')">@csrf @method('DELETE')<button class="btn small danger">���</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty">�� ���� ������ �����.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $suppliers->links() }}</div></div>
@endsection
