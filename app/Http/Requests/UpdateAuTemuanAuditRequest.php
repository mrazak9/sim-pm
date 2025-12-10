<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuTemuanAuditRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'auditee' => 'required|string|max:15',
            'lingkupaudit' => 'nullable|string|max:100',
            'bagian' => 'nullable|string|max:100',
            'tglaudit' => 'nullable|date',
            'wakilmanajemen' => 'nullable|string|max:100',
            'kriteria' => 'nullable|string',
            'statuskoreksi' => 'nullable|integer',
            'mayor' => 'nullable|integer|min:0',
            'minor' => 'nullable|integer|min:0',
            'observasi' => 'nullable|integer|min:0',
            // Detail arrays
            'uraian' => 'nullable|array',
            'uraian.*.uraian' => 'nullable|string',
            'akar_penyebab' => 'nullable|array',
            'akar_penyebab.*.akarpenyebab' => 'nullable|string',
            'analisis_penyebab' => 'nullable|array',
            'analisis_penyebab.*.analispenyebab' => 'nullable|string',
            'akibat' => 'nullable|array',
            'akibat.*.akibat' => 'nullable|string',
            'saran_perbaikan' => 'nullable|array',
            'saran_perbaikan.*.saranperbaikan' => 'nullable|string',
            'tindakan_koreksi' => 'nullable|array',
            'tindakan_koreksi.*.tindakankoreksi' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'auditee.required' => 'Auditee harus diisi',
        ];
    }
}
