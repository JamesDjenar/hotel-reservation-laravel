@extends('layouts.app')
@section('title','Pemesanan Saya')
@section('content')
<div class="page-heading"><div><span class="eyebrow">MY RESERVATIONS</span><h1>Pemesanan Saya</h1><p>Riwayat reservasi yang dibuat dengan akun Anda.</p></div><a class="btn btn-primary" href="{{ route('home') }}#rooms">Pesan Kamar</a></div>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Kamar</th><th>Check-in / Check-out</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>@forelse($bookings as $booking)<tr><td><strong>{{ $booking->booking_code }}</strong></td><td>{{ $booking->room->room_number }} · {{ $booking->room->roomType->name }}</td><td>{{ $booking->check_in->format('d/m/Y') }} – {{ $booking->check_out->format('d/m/Y') }}</td><td>Rp{{ number_format($booking->total_price,0,',','.') }}</td><td>@include('partials.status',['status'=>$booking->status])</td><td><a class="text-link" href="{{ route('buyer.bookings.show',$booking) }}">Detail</a></td></tr>@empty<tr><td colspan="6" class="empty-cell">Belum ada reservasi.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $bookings->links() }}</div></div>
@endsection
