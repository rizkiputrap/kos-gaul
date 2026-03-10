<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'nama_tipe' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'nama_tipe')->ignore($this->room_type?->id),
            ],
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_tipe.required' => 'Nama tipe kamar wajib diisi.',
        ];
    }
}

