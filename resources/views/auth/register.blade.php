@extends('layouts.app')

@section('content')

<h1>Create Account</h1>

<div class="card">

<form method="POST" action="/register">
@csrf

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button class="button">Register</button>

</form>

</div>

@endsection
