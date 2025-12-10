<?php

namespace App\Http\Requests\Referensi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuChecklistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pertanyaan' => 'sometimes|required|string',
            'referensi' => 'nullable|string|max:255',
            'bukti' => 'nullable|string|max:255',
            'is_aktif' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'pertanyaan.required' => 'Pertanyaan/Standar wajib diisi',
            'referensi.max' => 'Referensi maksimal 255 karakter',
            'bukti.max' => 'Bukti/Dokumen maksimal 255 karakter',
        ];
    }
}
