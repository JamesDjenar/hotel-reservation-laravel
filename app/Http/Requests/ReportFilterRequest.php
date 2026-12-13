<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() || $this->user()?->isStaff(); }
    public function rules(): array { return ['from' => ['nullable','date'], 'to' => ['nullable','date'], 'status' => ['nullable','in:pending_payment,pending_verification,confirmed,checked_in,completed,rejected,cancelled']]; }
    public function after(): array
    {
        return [function (Validator $validator) { if ($this->filled('from') && $this->filled('to') && $this->date('from') > $this->date('to')) $validator->errors()->add('to', 'Tanggal akhir harus sama atau setelah tanggal awal.'); }];
    }
}
