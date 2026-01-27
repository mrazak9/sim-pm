<?php

namespace App\Services;

use App\Repositories\AuTemuanAuditRepository;
use App\Repositories\AuLaporanAuditRepository;
use App\Models\AuUraian;
use App\Models\AuAkarPenyebab;
use App\Models\AuAnalisisPenyebab;
use App\Models\AuAkibat;
use App\Models\AuSaranPerbaikan;
use App\Models\AuTindakanKoreksi;
use Illuminate\Support\Facades\DB;

class AuTemuanAuditService
{
    protected $repository;
    protected $laporanRepository;

    public function __construct(
        AuTemuanAuditRepository $repository,
        AuLaporanAuditRepository $laporanRepository
    ) {
        $this->repository = $repository;
        $this->laporanRepository = $laporanRepository;
    }

    public function getAllTemuan($kodelap)
    {
        return $this->repository->getAllByKodelap($kodelap);
    }

    public function getTemuanById($notemuan)
    {
        return $this->repository->findById($notemuan);
    }

    public function createTemuan($kodelap, $data)
    {
        $laporan = $this->laporanRepository->findById($kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return DB::connection('simmutu')->transaction(function () use ($kodelap, $data) {
            $temuan = $this->repository->create([
                'kodelap' => $kodelap,
                'auditee' => $data['auditee'],
                'lingkupaudit' => $data['lingkupaudit'] ?? null,
                'bagian' => $data['bagian'] ?? null,
                'tglaudit' => $data['tglaudit'] ?? null,
                'wakilmanajemen' => $data['wakilmanajemen'] ?? null,
                'kriteria' => $data['kriteria'] ?? null,
                'statuskoreksi' => $data['statuskoreksi'] ?? null,
                'mayor' => $data['mayor'] ?? null,
                'minor' => $data['minor'] ?? null,
                'observasi' => $data['observasi'] ?? null,
            ]);

            $this->syncDetails($temuan->notemuan, $kodelap, $data);

            return $temuan->load([
                'uraian',
                'akarPenyebab',
                'analisisPenyebab',
                'akibat',
                'saranPerbaikan',
                'tindakanKoreksi'
            ]);
        });
    }

    public function updateTemuan($notemuan, $data)
    {
        $temuan = $this->repository->findById($notemuan);
        $laporan = $this->laporanRepository->findById($temuan->kodelap);
        $kodelap = $temuan->kodelap;

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return DB::connection('simmutu')->transaction(function () use ($notemuan, $kodelap, $data) {
            $temuan = $this->repository->update($notemuan, [
                'auditee' => $data['auditee'],
                'lingkupaudit' => $data['lingkupaudit'] ?? null,
                'bagian' => $data['bagian'] ?? null,
                'tglaudit' => $data['tglaudit'] ?? null,
                'wakilmanajemen' => $data['wakilmanajemen'] ?? null,
                'kriteria' => $data['kriteria'] ?? null,
                'statuskoreksi' => $data['statuskoreksi'] ?? null,
                'mayor' => $data['mayor'] ?? null,
                'minor' => $data['minor'] ?? null,
                'observasi' => $data['observasi'] ?? null,
            ]);

            $this->syncDetails($notemuan, $kodelap, $data);

            return $temuan->load([
                'uraian',
                'akarPenyebab',
                'analisisPenyebab',
                'akibat',
                'saranPerbaikan',
                'tindakanKoreksi'
            ]);
        });
    }

    public function deleteTemuan($notemuan)
    {
        $temuan = $this->repository->findById($notemuan);
        $laporan = $this->laporanRepository->findById($temuan->kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->delete($notemuan);
    }

    protected function syncDetails($notemuan, $kodelap, $data)
    {
        // Sync Uraian
        if (isset($data['uraian'])) {
            AuUraian::where('notemuan', $notemuan)->where('kodelap', $kodelap)->delete();
            foreach ($data['uraian'] as $item) {
                if (!empty($item['uraian'])) {
                    AuUraian::create([
                        'notemuan' => $notemuan,
                        'kodelap' => $kodelap,
                        'uraian' => $item['uraian']
                    ]);
                }
            }
        }

        // Sync Akar Penyebab
        if (isset($data['akar_penyebab'])) {
            AuAkarPenyebab::where('notemuan', $notemuan)->where('kodelap', $kodelap)->delete();
            foreach ($data['akar_penyebab'] as $item) {
                if (!empty($item['akarpenyebab'])) {
                    AuAkarPenyebab::create([
                        'notemuan' => $notemuan,
                        'kodelap' => $kodelap,
                        'akarpenyebab' => $item['akarpenyebab']
                    ]);
                }
            }
        }

        // Sync Analisis Penyebab
        if (isset($data['analisis_penyebab'])) {
            AuAnalisisPenyebab::where('notemuan', $notemuan)->where('kodelap', $kodelap)->delete();
            foreach ($data['analisis_penyebab'] as $item) {
                if (!empty($item['analispenyebab'])) {
                    AuAnalisisPenyebab::create([
                        'notemuan' => $notemuan,
                        'kodelap' => $kodelap,
                        'analispenyebab' => $item['analispenyebab']
                    ]);
                }
            }
        }

        // Sync Akibat
        if (isset($data['akibat'])) {
            AuAkibat::where('notemuan', $notemuan)->where('kodelap', $kodelap)->delete();
            foreach ($data['akibat'] as $item) {
                if (!empty($item['akibat'])) {
                    AuAkibat::create([
                        'notemuan' => $notemuan,
                        'kodelap' => $kodelap,
                        'akibat' => $item['akibat']
                    ]);
                }
            }
        }

        // Sync Saran Perbaikan
        if (isset($data['saran_perbaikan'])) {
            AuSaranPerbaikan::where('notemuan', $notemuan)->where('kodelap', $kodelap)->delete();
            foreach ($data['saran_perbaikan'] as $item) {
                if (!empty($item['saranperbaikan'])) {
                    AuSaranPerbaikan::create([
                        'notemuan' => $notemuan,
                        'kodelap' => $kodelap,
                        'saranperbaikan' => $item['saranperbaikan']
                    ]);
                }
            }
        }

        // Sync Tindakan Koreksi
        if (isset($data['tindakan_koreksi'])) {
            AuTindakanKoreksi::where('notemuan', $notemuan)->where('kodelap', $kodelap)->delete();
            foreach ($data['tindakan_koreksi'] as $item) {
                if (!empty($item['tindakankoreksi'])) {
                    AuTindakanKoreksi::create([
                        'notemuan' => $notemuan,
                        'kodelap' => $kodelap,
                        'tindakankoreksi' => $item['tindakankoreksi']
                    ]);
                }
            }
        }
    }
}

