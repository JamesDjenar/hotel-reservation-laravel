<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentProofRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['payment_method' => ['required','in:bank_transfer,e_wallet'], 'proof' => ['required','image','mimes:jpg,jpeg,png,webp','max:3072']]; }
}
