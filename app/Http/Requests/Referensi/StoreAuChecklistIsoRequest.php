<?php

namespace App\Http\Requests\Referensi;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuChecklistIsoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => 'required|string|max:20',
            'pertanyaan' => 'required|string',
            'klausul' => 'nullable|string|max:100',
            'referensi' => 'nullable|string|max:255',
            'bukti' => 'nullable|string|max:255',
            'is_aktif' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'No Checklist wajib diisi',
            'kode.max' => 'No Checklist maksimal 20 karakter',
            'pertanyaan.required' => 'Pertanyaan/Standar wajib diisi',
            'klausul.max' => 'Klausul ISO maksimal 100 karakter',
            'referensi.max' => 'Referensi maksimal 255 karakter',
            'bukti.max' => 'Bukti/Dokumen maksimal 255 karakter',
        ];
    }
}
