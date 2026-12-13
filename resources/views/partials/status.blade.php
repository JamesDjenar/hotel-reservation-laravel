@php
$map = [
 'pending_payment'=>['Menunggu Pembayaran','warning'], 'pending_verification'=>['Menunggu Verifikasi','info'],
 'confirmed'=>['Dikonfirmasi','success'], 'checked_in'=>['Check-in','success'], 'completed'=>['Selesai','muted'],
 'rejected'=>['Ditolak','danger'], 'cancelled'=>['Dibatalkan','muted'], 'pending'=>['Belum Dibayar','warning'],
 'submitted'=>['Terkirim','info'], 'verified'=>['Terverifikasi','success'],
 'available'=>['Tersedia','success'], 'maintenance'=>['Maintenance','warning'],
];
$entry = $map[$status] ?? [ucfirst(str_replace('_',' ',$status)),'muted'];
@endphp
<span class="badge badge-{{ $entry[1] }}">{{ $entry[0] }}</span>
