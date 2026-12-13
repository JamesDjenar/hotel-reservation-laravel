<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectPaymentRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isStaff() || $this->user()?->isAdmin(); }
    public function rules(): array { return ['rejection_reason' => ['required','string','min:5','max:500']]; }
}
