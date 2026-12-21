<x-navbar />
<div>
    <h1>Register</h1>
@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
<form method="POST" action="/register">
    @csrf
    <input name="name" placeholder="Name">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <input type="password" name="password_confirmation" placeholder="Confirm password">
    <button>Register</button>
</form>
</div>
