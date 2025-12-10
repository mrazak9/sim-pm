<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuChecklistAuditRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'klausul' => 'required|string|max:100',
            'pertanyaan' => 'required|string',
            'jawaban' => 'required|in:C,NC,OFI',
            'keterangan' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'klausul.required' => 'Klausul harus diisi',
            'pertanyaan.required' => 'Pertanyaan harus diisi',
            'jawaban.required' => 'Jawaban harus diisi',
            'jawaban.in' => 'Jawaban harus C (Conform), NC (Non-Conform), atau OFI (Opportunity for Improvement)',
        ];
    }
}
