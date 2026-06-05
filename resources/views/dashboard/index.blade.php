@extends('layout.app')
@section('content_title', 'Dashboard')
@section('content')
<div class="card"
    <div class="card-body">
        Welcome to BJM Konbini, <strong class="capitalize">{{ Auth::user()->name }}</strong>
    </div>
</div>
@endsection