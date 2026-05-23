@extends('layouts.app')

@section('content')

<h1>Create Plan</h1>

<div class="card">

<form method="POST" action="/plans">
@csrf

<label>Plan Name</label>
<input type="text" name="name">

<label>Price</label>
<input type="number" name="price">

<label>Interval</label>

<select name="interval">
<option value="monthly">Monthly</option>
<option value="yearly">Yearly</option>
</select>

<button class="button">
Create Plan
</button>

</form>

</div>

@endsection
