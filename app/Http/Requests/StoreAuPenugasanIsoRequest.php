<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuPenugasanIsoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'periodeauditiso' => 'required|string|max:7',
            'nosk' => 'nullable|string|max:30',
            'perihal' => 'nullable|string|max:255',
            'tglsktgs' => 'nullable|date',
            'pemberitugas' => 'required|integer',
            'namapemberitugas' => 'nullable|string|max:100',
            'temaaudit' => 'nullable|string|max:100',
            'lingkup' => 'nullable|string|max:100',
            'tglawalrapat' => 'nullable|date',
            'tglakhirrapat' => 'nullable|date|after_or_equal:tglawalrapat',
            'fileskiso' => 'nullable|string|max:100',
        ];
    }

    public function messages()
    {
        return [
            'periodeauditiso.required' => 'Periode audit ISO harus diisi',
            'pemberitugas.required' => 'Pemberi tugas harus diisi',
            'tglakhirrapat.after_or_equal' => 'Tanggal akhir rapat harus setelah atau sama dengan tanggal awal',
        ];
    }
}
