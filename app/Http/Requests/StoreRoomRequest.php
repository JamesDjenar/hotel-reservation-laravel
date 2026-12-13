<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array
    {
        return [
            'room_type_id' => ['required', 'exists:room_types,id'], 'room_number' => ['required', 'string', 'max:20', 'unique:rooms,room_number'.($this->route('room') ? ','.$this->route('room')->id : '')],
            'floor' => ['required', 'integer', 'min:1', 'max:100'], 'price_per_night' => ['required', 'numeric', 'min:1', 'max:1000000000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'], 'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:available,maintenance'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'amenities' => ['nullable', 'array'], 'amenities.*' => ['integer', 'exists:amenities,id'],
        ];
    }
}
