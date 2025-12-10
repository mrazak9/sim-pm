<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuLaporanAuditRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'periodeaudit' => 'required|string|max:7',
            'kodeunit' => 'required|string|max:10',
            'isselesai' => 'nullable|in:Y,T',
        ];
    }

    public function messages()
    {
        return [
            'periodeaudit.required' => 'Periode audit harus diisi',
            'kodeunit.required' => 'Unit kerja harus diisi',
        ];
    }
}
