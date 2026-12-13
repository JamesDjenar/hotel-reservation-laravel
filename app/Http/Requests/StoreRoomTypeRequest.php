<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomTypeRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array { return ['name' => ['required','string','max:100','unique:room_types,name'.($this->route('room_type') ? ','.$this->route('room_type')->id : '')], 'description' => ['nullable','string','max:1000'], 'base_price' => ['required','numeric','min:1'], 'capacity' => ['required','integer','min:1','max:20']]; }
}
