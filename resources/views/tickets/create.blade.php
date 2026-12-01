@extends('layouts.app')
@section('content')
<section class="card"><h1>Nueva solicitud</h1><form method="POST" action="{{ route('tickets.store') }}">@csrf
@include('tickets._form')
</form></section>
@endsection
