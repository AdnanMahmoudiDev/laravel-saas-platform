<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? "SaaS Platform" }}</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="container">

    <div class="dashboard-header">

        <div class="dashboard-title">
            SaaS Platform
        </div>

        <div>

            @auth
                <a href="/dashboard" class="button">Dashboard</a>

                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button class="dashboard-logout">Logout</button>
                </form>
            @endauth

            @guest
                <a href="/login" class="button">Login</a>
                <a href="/register" class="button">Register</a>
            @endguest

        </div>

    </div>

    <hr style="margin:20px 0">

    @yield('content')

</div>

</body>
</html>
