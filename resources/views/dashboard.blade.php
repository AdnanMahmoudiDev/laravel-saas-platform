<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="container">


    <div class="dashboard-header">
        <div class="dashboard-title">Wellcome {{ auth()->user()->name }} 👋</div>

        <form action="/logout" method="POST">
            @csrf
            <button class="dashboard-logout">Logout</button>
        </form>
    </div>


    <div class="stats-row">

        <div class="stats-box">
            <div class="stats-number">{{ auth()->user()->subscriptions->count() }}</div>
            <div class="stats-label">Active Subscriptions</div>
        </div>

        <div class="stats-box">
            <div class="stats-number"> {{ auth()->user()->created_at->format('Y') }} </div>
            <div class="stats-label">User Since</div>
        </div>

        <div class="stats-box">
            <div class="stats-number">{{ rand(80, 99) }}%</div>
            <div class="stats-label">Account Health</div>
        </div>

    </div>

    <hr style="margin: 28px 0;">


    <h2>Your Subscriptions</h2>

    @forelse(auth()->user()->subscriptions as $sub)
        <div class="subscription-item">

            <strong style="font-size: 1.1rem;">
                {{ $sub->plan->name }}
            </strong>

            <div style="margin-top: 8px; color: #555;">
                Starts: {{ $sub->started_at }} <br>
                Expires: {{ $sub->expires_at }}
            </div>

            <div class="subscription-status">
                {{ ucfirst($sub->status) }}
            </div>

        </div>
    @empty
        <p>You have not a subscrption plan.</p>
    @endforelse

    <a href="/plans" class="big-button">+ View All Plans</a>

</div>

</body>
</html>
