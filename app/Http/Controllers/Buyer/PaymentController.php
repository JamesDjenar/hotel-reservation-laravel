<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentProofRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function submit(PaymentProofRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('view', $booking);
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless(in_array($booking->status, ['pending_payment','rejected'], true), 422, 'Pemesanan tidak menerima bukti pembayaran pada status ini.');
        $payment = $booking->payment;
        abort_unless($payment, 404);
        $path = $request->file('proof')->store('payment-proofs', 'public');
        DB::transaction(function () use ($booking, $payment, $request, $path) {
            if ($payment->proof_path) Storage::disk('public')->delete($payment->proof_path);
            $payment->update(['payment_method' => $request->validated('payment_method'), 'proof_path' => $path, 'status' => 'submitted', 'verified_by' => null, 'verified_at' => null, 'rejection_reason' => null]);
            $booking->update(['status' => 'pending_verification']);
        });
        return back()->with('success','Bukti pembayaran berhasil dikirim dan menunggu verifikasi staff.');
    }
}
