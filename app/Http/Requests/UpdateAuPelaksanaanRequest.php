<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuPelaksanaanRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'urutan' => 'nullable|integer',
            'uraian' => 'required|string|max:255',
            'kodeunit' => 'required|string|max:10',
        ];
    }

    public function messages()
    {
        return [
            'uraian.required' => 'Nama peserta harus diisi',
            'kodeunit.required' => 'Unit kerja harus diisi',
        ];
    }
}
