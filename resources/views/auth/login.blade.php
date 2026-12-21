<x-navbar />
<div>
    <h1>Login</h1>
@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
<form method="POST" action="/login">
    @csrf
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button>Login</button>
</form>
</div>
