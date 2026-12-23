@extends('layouts.app')
@section('title','����� ���')
@section('content')<div class="page-head"><h1>����� ��� ����</h1><a class="btn secondary" href="{{ route('categories.index') }}">����</a></div>
<div class="card"><form method="POST" action="{{ route('categories.store') }}">@csrf @include('categories._form')<div class="form-actions"><button class="btn">��� �����</button><a class="btn secondary" href="{{ route('categories.index') }}">�����</a></div></form></div>
@endsection
