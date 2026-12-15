<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campaign Iklan</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/"><i class="bi bi-megaphone"></i> Campaign Iklan</a>
        @auth
            <a href="{{ route('campaigns.index') }}" class="btn btn-light btn-sm">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a>
        @endauth
    </div>
</nav>

@yield('content')

<footer class="bg-dark text-white text-center py-3 mt-5">
    <small>&copy; {{ date('Y') }} UAS Rekayasa Web - Universitas Pamulang</small>
</footer>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
