@extends('layouts.app')
@section('title','�������')
@section('content')
<div class="page-head"><div><h1>�������</h1><div class="muted">����� ������ �����������</div></div><a class="btn" href="{{ route('categories.create') }}">+ ����� ���</a></div>
<div class="card"><div class="toolbar" style="margin-bottom:14px"><form method="GET"><input name="q" value="{{ request('q') }}" placeholder="���� �� ���..."><button class="btn secondary">���</button></form></div>
<div class="table-wrap"><table><thead><tr><th>#</th><th>��� �����</th><th>��� ��������</th><th>�����</th><th>���������</th></tr></thead><tbody>
@forelse($categories as $category)<tr><td>{{ $category->id }}</td><td><strong>{{ $category->name }}</strong></td><td>{{ $category->products_count }}</td><td>{{ $category->description ?: '�' }}</td><td><div class="actions"><a class="btn small secondary" href="{{ route('categories.edit',$category) }}">�����</a><form class="inline" method="POST" action="{{ route('categories.destroy',$category) }}" onsubmit="return confirm('�� ���� ��� ��� �����')">@csrf @method('DELETE')<button class="btn small danger">���</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty">�� ���� �����. ���� ������ ��� ����.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $categories->links() }}</div></div>
@endsection
