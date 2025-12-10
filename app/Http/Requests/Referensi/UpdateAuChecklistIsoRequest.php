<?php

namespace App\Http\Requests\Referensi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuChecklistIsoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pertanyaan' => 'sometimes|required|string',
            'klausul' => 'nullable|string|max:100',
            'referensi' => 'nullable|string|max:255',
            'bukti' => 'nullable|string|max:255',
            'is_aktif' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'pertanyaan.required' => 'Pertanyaan/Standar wajib diisi',
            'klausul.max' => 'Klausul ISO maksimal 100 karakter',
            'referensi.max' => 'Referensi maksimal 255 karakter',
            'bukti.max' => 'Bukti/Dokumen maksimal 255 karakter',
        ];
    }
}
