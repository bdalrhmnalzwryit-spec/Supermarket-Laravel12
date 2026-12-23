@extends('layouts.app')
@section('title','����� - ��������')
@section('content')<div class="page-head"><h1>����� ��������</h1><a class="btn secondary" href="{{ route('suppliers.index') }}">����</a></div><div class="card"><form method="POST" action="{{ route('suppliers.update',$supplier) }}">@csrf @method('PUT') @include('suppliers._form')<div class="form-actions"><button class="btn">��� ���������</button><a class="btn secondary" href="{{ route('suppliers.index') }}">�����</a></div></form></div>
@endsection
