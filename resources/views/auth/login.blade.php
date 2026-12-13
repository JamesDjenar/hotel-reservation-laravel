@extends('layouts.app')
@section('title','Masuk')
@section('content')
<div class="auth-wrap"><div class="auth-intro"><span class="eyebrow">WELCOME BACK</span><h1>Masuk ke akun Anda.</h1><p>Lanjutkan proses reservasi dan pantau status pembayaran kamar hotel.</p></div><form class="panel auth-card" method="POST" action="{{ route('login') }}">@csrf<h2>Login</h2><p class="muted">Gunakan email dan password akun Anda.</p><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><label class="checkbox"><input type="checkbox" name="remember"> Ingat saya</label><button class="btn btn-primary btn-block mt-16">Masuk</button><p class="auth-switch">Belum memiliki akun? <a href="{{ route('register') }}">Daftar pembeli</a></p></form></div>
@endsection
