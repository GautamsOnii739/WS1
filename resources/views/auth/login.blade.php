@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h1>Login</h1>

@include('partials.errors')

<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button>Login</button>
</form>
@endsection
