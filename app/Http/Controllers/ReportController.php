<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    private function query(array $filters)
    {
        return Booking::query()->with(['user','room.roomType','payment'])
            ->when($filters['from'] ?? null, fn ($q,$date) => $q->whereDate('created_at','>=',$date))
            ->when($filters['to'] ?? null, fn ($q,$date) => $q->whereDate('created_at','<=',$date))
            ->when($filters['status'] ?? null, fn ($q,$status) => $q->where('status',$status))
            ->latest();
    }
    public function index(ReportFilterRequest $request): View
    {
        $filters = $request->validated(); $bookings = $this->query($filters)->paginate(15)->withQueryString();
        $total = $this->query($filters)->get()->sum('total_price');
        return view('admin.reports.index', compact('bookings','filters','total'));
    }
    public function pdf(ReportFilterRequest $request): Response
    {
        $filters = $request->validated(); $bookings = $this->query($filters)->get();
        $pdf = Pdf::loadView('admin.reports.pdf', compact('bookings','filters'))->setPaper('a4','landscape');
        return $pdf->download('laporan-reservasi-'.now()->format('Ymd-His').'.pdf');
    }
    public function csv(ReportFilterRequest $request): StreamedResponse
    {
        $filters = $request->validated(); $bookings = $this->query($filters)->get();
        $filename = 'laporan-reservasi-'.now()->format('Ymd-His').'.csv';
        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output','w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Kode Booking','Pembeli','Email','Kamar','Check In','Check Out','Malam','Total','Status Booking','Status Pembayaran','Dibuat']);
            foreach ($bookings as $booking) fputcsv($out, [$booking->booking_code,$booking->user->name,$booking->user->email,$booking->room->room_number,$booking->check_in->format('Y-m-d'),$booking->check_out->format('Y-m-d'),$booking->nights,$booking->total_price,$booking->status,$booking->payment?->status ?? '-', $booking->created_at->format('Y-m-d H:i:s')]);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
