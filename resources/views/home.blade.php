@extends('layouts.app')
@section('title','Beranda')
@section('content')
<section class="hero">
    <div class="hero-copy"><span class="eyebrow">STAY COMFORTABLY</span><h1>Temukan kamar yang tepat untuk perjalanan Anda.</h1><p>Jelajahi pilihan kamar, pesan sesuai tanggal menginap, dan pantau status reservasi dari satu tempat.</p>
        <div class="hero-actions"><a class="btn btn-primary" href="#rooms">Jelajahi Kamar</a>@guest<a class="btn btn-ghost" href="{{ route('register') }}">Buat Akun</a>@endguest</div>
    </div>
    <div class="hero-panel"><div class="hero-panel-top">YOUR NEXT STAY</div><div class="hero-number">01</div><p>Proses reservasi transparan, mulai dari pemesanan hingga konfirmasi pembayaran.</p><div class="hero-line"></div><div class="hero-meta"><span>AMAN</span><span>NYAMAN</span><span>MUDAH</span></div></div>
</section>
<section id="rooms" class="section-head"><div><span class="eyebrow">ROOM COLLECTION</span><h2>Pilihan Kamar</h2><p>Harga ditampilkan per malam. Ketersediaan dikonfirmasi berdasarkan tanggal pemesanan.</p></div></section>
<div class="room-grid">
@forelse($rooms as $room)
    <article class="room-card"><img src="{{ $room->image_url }}" alt="Kamar {{ $room->room_number }}"><div class="room-card-body"><div class="room-card-title"><div><span class="eyebrow">{{ $room->roomType->name }}</span><h3>Kamar {{ $room->room_number }}</h3></div><span class="capacity">{{ $room->capacity }} Tamu</span></div><p class="muted">{{ \Illuminate\Support\Str::limit($room->description, 90) }}</p><div class="amenity-list">@foreach($room->amenities->take(4) as $amenity)<span>{{ $amenity->name }}</span>@endforeach</div><div class="room-card-bottom"><strong>Rp{{ number_format($room->price_per_night,0,',','.') }} <small>/ malam</small></strong><a href="{{ route('rooms.show',$room) }}" class="btn btn-primary btn-small">Detail</a></div></div></article>
@empty
    <div class="empty-state">Belum ada kamar yang tersedia. Silakan cek kembali nanti.</div>
@endforelse
</div>
@endsection
