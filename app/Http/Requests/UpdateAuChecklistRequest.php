<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuChecklistRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'standar' => 'required|string',
            'referensi' => 'nullable|string',
            'dokumen' => 'nullable|string',
            'nilai' => 'required|integer|in:0,1',
            'kategori' => 'nullable|string|max:10',
            'jenjang' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'standar.required' => 'Standar harus diisi',
            'nilai.required' => 'Ketersediaan dokumen harus dipilih',
            'nilai.in' => 'Nilai harus 0 atau 1',
        ];
    }
}
