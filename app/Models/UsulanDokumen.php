<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsulanDokumen extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.iso_usulan';
    protected $primaryKey = 'idusulan';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'nodoc',
        'kodeunit',
        'nip',
        'tglusulan',
        'kodejnsdoc',
        'namadoc',
        'norevisi',
        'nofppd',
        'tglfppd',
        'uraiansebelum',
        'uraiansesudah',
        'fileusulandok',
        'kodeunittujuan',
        'fileusulandoklama',
        'jnsperubahan',
        'uraian',
        'idmr',
        'issetuju',
        'tglsetuju',
        'catatanmr',
        'flagbaca',
        'nipketua',
        'issetujuketua',
        'tglsetujuketua',
        'catatanketua',
        'flagbacaketua',
        'issetujumr',
        'tglsetujumr',
        'idpegawai',
        'fileusulandokbaru',
        'status',
        'sumberdata',
        'namapemohon',
        'idparentusulan',
        'parentusulan',
        'ishapus',
        'namamr',
        'idusulanref',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected $casts = [
        'tglusulan' => 'date',
        'tglfppd' => 'date',
        'tglsetuju' => 'date',
        'tglsetujuketua' => 'date',
        'tglsetujumr' => 'date',
        'norevisi' => 'integer',
        'nofppd' => 'integer',
        'idmr' => 'integer',
        'idpegawai' => 'integer',
        'idparentusulan' => 'integer',
        'ishapus' => 'integer',
        'idusulanref' => 'integer',
    ];

    // ==========================================
    // ACCESSORS
    // ==========================================

    public function getIdAttribute()
    {
        return $this->attributes['idusulan'] ?? null;
    }

    public function getNoDokumenAttribute()
    {
        return $this->attributes['nodoc'] ?? null;
    }

    public function getNamaDokumenAttribute()
    {
        return $this->attributes['namadoc'] ?? null;
    }

    public function getTanggalUsulanAttribute()
    {
        return $this->attributes['tglusulan'] ?? null;
    }

    public function getJenisPerubahanLabelAttribute()
    {
        return match ($this->jnsperubahan) {
            'B' => 'Baru',
            'R' => 'Revisi',
            'H' => 'Hapus',
            default => '-',
        };
    }

    public function getStatusApprovalAttribute()
    {
        // Check MR approval first
        if ($this->issetujumr === '1') {
            return 'approved';
        } elseif ($this->issetujumr === '2') {
            return 'rejected';
        }

        // Check ketua approval
        if ($this->issetujuketua === '1') {
            return 'approved_ketua';
        } elseif ($this->issetujuketua === '2') {
            return 'rejected_ketua';
        }

        return 'pending';
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status_approval) {
            'approved' => 'Disetujui MR',
            'rejected' => 'Ditolak MR',
            'approved_ketua' => 'Disetujui Ketua',
            'rejected_ketua' => 'Ditolak Ketua',
            'pending' => 'Dalam Proses',
            default => 'Dalam Proses',
        };
    }

    public function getTipeDokumenAttribute()
    {
        return $this->jenisDokumen?->tipedoc ?? null;
    }

    public function getIsInternalAttribute()
    {
        return $this->tipe_dokumen === 'I';
    }

    public function getIsEksternalAttribute()
    {
        return $this->tipe_dokumen === 'E';
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeNotDeleted($query)
    {
        return $query->where(function ($q) {
            $q->where('ishapus', 0)->orWhereNull('ishapus');
        });
    }

    public function scopeInternal($query)
    {
        return $query->whereHas('jenisDokumen', function ($q) {
            $q->where('tipedoc', 'I');
        });
    }

    public function scopeEksternal($query)
    {
        return $query->whereHas('jenisDokumen', function ($q) {
            $q->where('tipedoc', 'E');
        });
    }

    public function scopeByUnit($query, $kodeunit)
    {
        return $query->where('kodeunit', $kodeunit);
    }

    public function scopeByJenisDokumen($query, $kodejnsdoc)
    {
        return $query->where('kodejnsdoc', $kodejnsdoc);
    }

    public function scopePending($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('issetujumr')
                ->orWhere('issetujumr', '');
        });
    }

    public function scopeApproved($query)
    {
        return $query->where('issetujumr', '1');
    }

    public function scopeRejected($query)
    {
        return $query->where('issetujumr', '2');
    }

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function jenisDokumen()
    {
        return $this->belongsTo(JenisDokumen::class, 'kodejnsdoc', 'kodejnsdoc');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'kodeunit', 'kodeunit');
    }

    public function unitTujuan()
    {
        return $this->belongsTo(UnitKerja::class, 'kodeunittujuan', 'kodeunit');
    }

    public function dokumenUsulan()
    {
        return $this->hasMany(DokumenUsulan::class, 'idusulan', 'idusulan');
    }

    public function parentUsulan()
    {
        return $this->belongsTo(UsulanDokumen::class, 'idparentusulan', 'idusulan');
    }

    public function childUsulan()
    {
        return $this->hasMany(UsulanDokumen::class, 'idparentusulan', 'idusulan');
    }
}

