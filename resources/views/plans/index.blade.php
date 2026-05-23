@extends('layouts.app')

@section('content')

<h1>Subscription Plans</h1>

@foreach($plans as $plan)

<div class="card">

<h2>{{ $plan->name }}</h2>

<p>
Price: <strong>{{ $plan->price }}$</strong>
</p>

<p>
Interval: {{ $plan->interval }}
</p>

<a href="/subscribe/{{ $plan->id }}" class="button">
Subscribe
</a>

</div>

@endforeach

@endsection
