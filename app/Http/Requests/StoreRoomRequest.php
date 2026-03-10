<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'nomor_kamar' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'nomor_kamar')->ignore($this->room?->id),
            ],
            'id_room_types' => ['required', 'exists:room_types,id'],
            'maksimal_penghuni' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'id_room_types.required' => 'Jenis kamar wajib dipilih.',
            'maksimal_penghuni.required' => 'Maksimal penghuni wajib diisi.',
        ];
    }
}

