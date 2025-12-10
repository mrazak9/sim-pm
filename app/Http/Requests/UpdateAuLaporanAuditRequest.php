<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuLaporanAuditRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'isselesai' => 'nullable|in:Y,T',
            'keterangan' => 'nullable|string',
            'maksudaudit' => 'nullable|string',
            'tujuanaudit' => 'nullable|string',
            'ruanglingkupaudit' => 'nullable|string',
            'tglaudit' => 'nullable|date',
            'tglberitaacara' => 'nullable|date',
            'ketuabpm' => 'nullable|integer',
            'kesimpulan' => 'nullable|string',
            'tglttdlaporan' => 'nullable|date',
            'ketuatim' => 'nullable|integer',
            'rekomendasi' => 'nullable|string',
            'tglauditakhir' => 'nullable|date',
        ];
    }
}
