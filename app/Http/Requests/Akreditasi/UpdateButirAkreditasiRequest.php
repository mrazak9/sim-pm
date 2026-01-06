<?php

namespace App\Http\Requests\Akreditasi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateButirAkreditasiRequest extends FormRequest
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
        $butirId = $this->route('id') ?? $this->route('butir_akreditasi');

        return [
            'kode' => [
                'sometimes',
                'string',
                'max:50',
                // No unique constraint - same kode can exist for different instrumen
                // This is valid in accreditation system
            ],
            'nama' => 'sometimes|string|max:255',
            'deskripsi' => 'nullable|string',
            'instrumen' => 'sometimes|string|max:50',
            'kategori' => 'sometimes|string|max:100',
            'bobot' => 'nullable|numeric|min:0|max:100',
            'parent_id' => 'nullable|exists:butir_akreditasis,id',
            'urutan' => 'nullable|integer|min:0',
            'is_mandatory' => 'boolean',
            'periode_akreditasi_id' => 'nullable|exists:periode_akreditasis,id',
            'template_id' => 'nullable|exists:butir_akreditasis,id',
            'metadata' => 'nullable|array',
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
            'kode.string' => 'Kode butir akreditasi harus berupa teks',
            'kode.unique' => 'Kode butir akreditasi sudah digunakan',
            'kode.max' => 'Kode butir akreditasi maksimal 50 karakter',
            'nama.string' => 'Nama butir akreditasi harus berupa teks',
            'nama.max' => 'Nama butir akreditasi maksimal 255 karakter',
            'instrumen.string' => 'Instrumen harus berupa teks',
            'instrumen.max' => 'Instrumen maksimal 50 karakter',
            'kategori.string' => 'Kategori harus berupa teks',
            'kategori.max' => 'Kategori maksimal 100 karakter',
            'bobot.numeric' => 'Bobot harus berupa angka',
            'bobot.min' => 'Bobot minimal 0',
            'bobot.max' => 'Bobot maksimal 100',
            'parent_id.exists' => 'Parent butir akreditasi tidak ditemukan',
            'urutan.integer' => 'Urutan harus berupa angka',
            'urutan.min' => 'Urutan minimal 0',
            'is_mandatory.boolean' => 'Status wajib harus berupa boolean',
            'periode_akreditasi_id.exists' => 'Periode akreditasi tidak ditemukan',
            'template_id.exists' => 'Template butir akreditasi tidak ditemukan',
            'metadata.array' => 'Metadata harus berupa array',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
