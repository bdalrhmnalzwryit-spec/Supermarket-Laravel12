@extends('layouts.app')
@section('title','����� ����')
@section('content')<div class="page-head"><h1>����� ���� ����</h1><a class="btn secondary" href="{{ route('products.index') }}">����</a></div><div class="card"><form method="POST" action="{{ route('products.store') }}">@csrf @include('products._form')<div class="form-actions"><button class="btn">��� ������</button><a class="btn secondary" href="{{ route('products.index') }}">�����</a></div></form></div>
@endsection
