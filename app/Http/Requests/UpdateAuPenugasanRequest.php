<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuPenugasanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $periodeaudit = $this->route('id');

        return [
            'periodeaudit' => "required|string|max:7|unique:simmutu.mutu.au_penugasan,periodeaudit,{$periodeaudit},periodeaudit",
            'nosk' => 'nullable|string|max:30',
            'perihal' => 'nullable|string|max:255',
            'tglsktgs' => 'nullable|date',
            'pemberitugas' => 'required|integer',
            'temaaudit' => 'nullable|string|max:100',
            'lingkup' => 'nullable|string|max:100',
            'tglawalrapat' => 'nullable|date',
            'tglakhirrapat' => 'nullable|date|after_or_equal:tglawalrapat',
            'filesk' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'namapemberitugas' => 'nullable|string|max:100',
            'jadwalaudit' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'periodeaudit.required' => 'Periode audit wajib diisi',
            'periodeaudit.unique' => 'Periode audit sudah ada',
            'pemberitugas.required' => 'Pemberi tugas wajib diisi',
            'tglakhirrapat.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal awal',
            'filesk.mimes' => 'File SK harus berformat PDF, DOC, atau DOCX',
            'filesk.max' => 'Ukuran file SK maksimal 5MB',
        ];
    }
}

