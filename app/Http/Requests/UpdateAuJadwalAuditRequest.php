<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuJadwalAuditRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tanggalmulai' => 'required|date',
            'tanggalselesai' => 'nullable|date|after_or_equal:tanggalmulai',
            'waktuaudit' => 'nullable|string|max:50',
            'kegiatan' => 'required|string',
            'pj' => 'nullable|string|max:100',
            'audit' => 'nullable|string|max:255',
            'tipeaudit' => 'nullable|string|max:255',
            'standaraudit' => 'nullable|string|max:255',
            'lingkupaudit' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'tanggalmulai.required' => 'Tanggal mulai harus diisi',
            'tanggalmulai.date' => 'Format tanggal mulai tidak valid',
            'tanggalselesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai',
            'kegiatan.required' => 'Kegiatan harus diisi',
        ];
    }
}
