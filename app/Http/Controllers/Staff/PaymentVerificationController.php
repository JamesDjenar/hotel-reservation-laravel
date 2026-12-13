<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectPaymentRequest;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with(['booking.user','booking.room.roomType','verifier'])->latest()->paginate(12);
        return view('staff.payments.index', compact('payments'));
    }
    public function verify(Payment $payment): RedirectResponse
    {
        abort_unless(in_array(auth()->user()->role,['staff','admin'],true),403);
        abort_unless($payment->status === 'submitted' && $payment->proof_path, 422, 'Pembayaran belum memiliki bukti yang dapat diverifikasi.');
        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'verified', 'verified_by' => auth()->id(), 'verified_at' => now(), 'rejection_reason' => null]);
            $payment->booking()->update(['status' => 'confirmed']);
        });
        return back()->with('success','Pembayaran berhasil diverifikasi. Pemesanan dikonfirmasi.');
    }
    public function reject(RejectPaymentRequest $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->status === 'submitted', 422, 'Pembayaran tidak sedang menunggu verifikasi.');
        DB::transaction(function () use ($payment, $request) {
            $payment->update(['status' => 'rejected', 'verified_by' => auth()->id(), 'verified_at' => now(), 'rejection_reason' => $request->validated('rejection_reason')]);
            $payment->booking()->update(['status' => 'rejected']);
        });
        return back()->with('success','Pembayaran ditolak. Pembeli dapat mengirim ulang bukti pembayaran.');
    }
}
