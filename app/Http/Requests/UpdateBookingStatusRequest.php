<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingStatusRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isStaff() || $this->user()?->isAdmin(); }
    public function rules(): array { return ['status' => ['required','in:checked_in,completed']]; }
}
