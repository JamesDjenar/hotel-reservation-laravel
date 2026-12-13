<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hotel Reservation') | Hotel Reservation</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark">H</span> HOTEL<span class="brand-light">RESERVATION</span></a>
    <nav class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if(auth()->user()->isBuyer()) <a href="{{ route('buyer.bookings.index') }}">Pemesanan Saya</a> @endif
            @if(auth()->user()->isAdmin()) <a href="{{ route('admin.rooms.index') }}">Kelola Kamar</a><a href="{{ route('admin.reports.index') }}">Laporan</a> @endif
            @if(auth()->user()->isStaff() || auth()->user()->isAdmin()) <a href="{{ route('staff.payments.index') }}">Verifikasi</a> @endif
            <span class="nav-user">{{ auth()->user()->name }} · {{ strtoupper(auth()->user()->role) }}</span>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-outline btn-small" type="submit">Keluar</button></form>
        @else
            <a href="{{ route('login') }}">Masuk</a><a class="btn btn-primary btn-small" href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
</header>
<main class="container">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><strong>Periksa kembali data:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @yield('content')
</main>
<footer class="footer"><div>© {{ date('Y') }} Hotel Reservation System · Laravel 11</div><div>Reservasi kamar lebih mudah dan teratur.</div></footer>
</body>
</html>
