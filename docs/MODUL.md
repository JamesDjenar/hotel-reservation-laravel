# Rekomendasi Pembagian Modul Kelompok

Sesuai arahan dosen, setiap anggota mengerjakan modul end-to-end (Route → Controller → Model/Service → Request → View → Test), bukan pembagian frontend/backend.

| Anggota | Modul | File/folder utama | Hasil yang didemokan |
|---|---|---|---|
| Mahasiswa 1 | Manajemen kamar dan master fasilitas | `Admin/RoomController`, `Room`, `RoomType`, `Amenity`, `StoreRoomRequest`, `resources/views/admin/rooms`, migrations terkait | Admin tambah/edit/hapus kamar, upload foto, mengatur fasilitas |
| Mahasiswa 2 | Reservasi dan pembayaran | `Buyer/BookingController`, `PaymentController`, `Staff/PaymentVerificationController`, `BookingService`, `Booking`, `Payment`, Form Requests, views buyer/staff | Pembeli pesan kamar, mengunggah bukti, staff verifikasi dan mengubah status |
| Kolaborasi bersama | Autentikasi, role, policy, laporan, testing, dokumentasi, integrasi | `Auth/*`, middleware, policy, `ReportController`, tests, README | Login 3 role, pembatasan akses, laporan PDF/CSV, fresh install |

**Penting:** ganti label Mahasiswa 1 dan Mahasiswa 2 dengan nama/NIM yang sebenarnya. Masing-masing anggota membuat commit terpisah menggunakan akun GitHub sendiri agar riwayat kontribusi dapat dinilai dosen.
