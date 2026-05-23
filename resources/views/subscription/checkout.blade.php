@extends('layouts.app')

@section('content')

<h1>Checkout</h1>

<div class="card">

<h2>{{ $plan->name }}</h2>

<p>Price: {{ $plan->price }}$</p>

<p>Interval: {{ $plan->interval }}</p>

</div>

<form method="POST" action="/subscribe/{{ $plan->id }}">
@csrf

<button class="big-button">
Confirm Payment
</button>

</form>

@endsection
