@extends('layouts.app')

@section('title', 'Register')

@section('content')
<h1>Register</h1>

@include('partials.errors')

<form method="POST" action="{{ route('register.store') }}">
    @csrf
    <input name="name" placeholder="Name" value="{{ old('name') }}">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <input type="password" name="password_confirmation" placeholder="Confirm password">
    <button>Register</button>
</form>
@endsection
