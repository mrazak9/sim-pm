<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;

class StoreTahunAkademikRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kode_tahun' => 'required|string|max:5',
            'nama_tahun' => 'required|string|max:100',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_tahun.required' => 'Kode Tahun Akademik wajib diisi',
            'kode_tahun.max' => 'Kode Tahun Akademik maksimal 5 karakter (format: YYYYS)',
            'nama_tahun.required' => 'Nama Tahun Akademik wajib diisi',
            'nama_tahun.max' => 'Nama Tahun Akademik maksimal 100 karakter',
        ];
    }
}
