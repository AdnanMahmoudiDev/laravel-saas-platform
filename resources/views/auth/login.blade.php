@extends('layouts.app')

@section('content')

<h1>Login</h1>

<div class="card">

<form method="POST" action="/login">
@csrf

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button class="button">Login</button>

</form>

</div>

@endsection
