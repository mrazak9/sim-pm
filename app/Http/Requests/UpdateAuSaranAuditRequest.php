<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuSaranAuditRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'skor' => 'nullable|string|max:10',
            'predikat' => 'nullable|string|max:50',
            'temuan' => 'required|string',
            'saran' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'temuan.required' => 'Temuan positif harus diisi',
            'skor.max' => 'Skor maksimal 10 karakter',
            'predikat.max' => 'Predikat maksimal 50 karakter',
        ];
    }
}
