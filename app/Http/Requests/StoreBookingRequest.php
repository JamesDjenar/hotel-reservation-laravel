<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isBuyer() ?? false; }
    public function rules(): array
    {
        return ['room_id' => ['required','integer','exists:rooms,id'], 'check_in' => ['required','date','after_or_equal:today'], 'check_out' => ['required','date','after:check_in'], 'guests' => ['required','integer','min:1','max:20'], 'notes' => ['nullable','string','max:1000']];
    }
}
