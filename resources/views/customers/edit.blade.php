@extends('layouts.app')
@section('title','����� - �������')
@section('content')<div class="page-head"><h1>����� ��������</h1><a class="btn secondary" href="{{ route('customers.index') }}">����</a></div><div class="card"><form method="POST" action="{{ route('customers.update',$customer) }}">@csrf @method('PUT') @include('customers._form')<div class="form-actions"><button class="btn">��� ���������</button><a class="btn secondary" href="{{ route('customers.index') }}">�����</a></div></form></div>
@endsection
