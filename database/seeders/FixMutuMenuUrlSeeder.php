<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FixMutuMenuUrlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Memperbaiki URL menu di modul MUTU yang tidak memiliki prefix /mutu
     */
    public function run(): void
    {
        try {
            // DB::connection('simmutu')->beginTransaction();
            DB::connection()->beginTransaction();

            // Mapping menu yang perlu diperbaiki
            // Format: 'nama_file_lama' => 'nama_file_baru_dengan_prefix_mutu'
            $menuMappings = [
                // Home & Dashboard
                'home' => '/mutu/dashboard',

                // Akreditasi
                'list_periodebanpt' => '/mutu/akreditasi/periode',
                'list_borangbanpt' => '/mutu/akreditasi/butir',
                'list_isiedps' => '/mutu/akreditasi/evaluasi-diri',
                'list_butirpenilaian' => '/mutu/akreditasi/elemen-penilaian',
                'list_edisipenilaian' => '/mutu/akreditasi/edisi-penilaian',
                'list_dokumenpend' => '/mutu/akreditasi/dokumen',
                'list_evaluasidiri' => '/mutu/akreditasi/komponen-evaluasi',
                'list_banpt' => '/mutu/akreditasi/edisi',
                'list_butirbanpt' => '/mutu/akreditasi/butir',
                'list_penilaianborang' => '/mutu/akreditasi/penilaian-awal',
                'list_beritaacara' => '/mutu/akreditasi/berita-acara',
                'list_penilaianakhir' => '/mutu/akreditasi/penilaian-akhir',
                'list_rekomendasi' => '/mutu/akreditasi/rekomendasi',
                'list_assesor' => '/mutu/akreditasi/tim-auditor',
                'list_hasilakhir' => '/mutu/akreditasi/hasil-akhir',
                'list_lkpt' => '/mutu/akreditasi/lkpt',
                'list_lkps' => '/mutu/akreditasi/lkps',

                // KPI & Rencana Mutu
                'list_mappingindikatorkpi' => '/mutu/kpi/mapping-indikator',
                'list_indikatorkpijabatan' => '/mutu/kpi/indikator-jabatan',
                'list_templateindikatorjabatan' => '/mutu/kpi/mapping-jabatan',
                'list_kpiindikator' => '/mutu/kpi/indikator',
                'list_periodekpi' => '/mutu/kpi/periode',
                'list_perencanaan_kpiunit' => '/mutu/kpi/perencanaan',
                'list_capaiankpiunit' => '/mutu/kpi/capaian',
                'list_periodekpijabatan' => '/mutu/kpi/periode-jabatan',
                'list_perencanaankpijabatan' => '/mutu/kpi/perencanaan-jabatan',
                'list_capaiankpijabatan' => '/mutu/kpi/capaian-jabatan',

                // Manajemen Dokumen
                'list_usulandokeks' => '/mutu/dokumen/eksternal',
                'list_usulandok' => '/mutu/dokumen/internal',
                'list_detaildok' => '/mutu/dokumen/detail',

                // Manajemen Representatif
                'list_mr' => '/mutu/master-data/manajemen-representatif',
                'list_unit' => '/mutu/master-data/unit-kerja',
                'list_rekanan' => '/mutu/master-data/rekanan',

                // Audit
                'list_biro' => '/mutu/audit/badan-sertifikasi',
                'list_biroiso' => '/mutu/audit/badan-sertifikasi-iso',
                'list_auditor' => '/mutu/audit/sk-auditor',
                'list_auditoriso' => '/mutu/audit/sk-auditor-iso',
                'list_auditorbertugas' => '/mutu/audit/surat-tugas',
                'list_auditorber tugasiso' => '/mutu/audit/surat-tugas-iso',
                'list_auperiode' => '/mutu/audit/periode',
                'list_auperiodeiso' => '/mutu/audit/periode-iso',
                'list_uploadaudit' => '/mutu/audit/form',
                'list_uploadauditiso' => '/mutu/audit/form-iso',
                'list_auhasilaudit' => '/mutu/audit/laporan',
                'list_auhasilauditiso' => '/mutu/audit/laporan-iso',
                'list_aurekapaudit' => '/mutu/audit/rekap',
                'list_aurekapauditiso' => '/mutu/audit/rekap-iso',
                'list_sertifikatext' => '/mutu/audit/sertifikasi-eksternal',
                'list_auditext' => '/mutu/audit/audit-eksternal',
                'list_checklist' => '/mutu/audit/checklist',

                // Kuesioner
                'list_kuesionerakad' => '/mutu/kuesioner/soal-akademik',
                'list_hasilkuesionerakad' => '/mutu/kuesioner/hasil-akademik',
                'list_periodekuesioner' => '/mutu/kuesioner/periode',
                'list_kuesionernonakademik' => '/mutu/kuesioner/daftar-non-akademik',
                'list_kueanswresult' => '/mutu/kuesioner/hasil',
                'list_kuestatsnakad' => '/mutu/kuesioner/statistika',
                'list_hasilkuesionerakadelearn' => '/mutu/kuesioner/hasil-elearning',
                'list_jawaban' => '/mutu/kuesioner/tipe-jawaban',
                'ms_periodequeakad' => '/mutu/kuesioner/periode-akademik',
                'list_pertanyaan' => '/mutu/kuesioner/pertanyaan',

                // Program Kerja
                'list_sasaran' => '/mutu/program/sasaran',
                'list_programrenop' => '/mutu/program/rencana-operasional',
                'list_programiku' => '/mutu/program/iku',
                'list_programrenstra' => '/mutu/program/rencana-strategis',
                'list_programrenopevaluasi' => '/mutu/program/rencana-operasional-evaluasi',
                'list_program' => '/mutu/program/daftar',
                'list_indikator' => '/mutu/program/indikator',

                // Standar Mutu
                'list_standarbanpt' => '/mutu/standar/indikator-spmi',
                'list_standarotomasi' => '/mutu/standar/indikator-otomasi',
                'list_standarbanptevaluasi' => '/mutu/standar/evaluasi',
                'list_periode' => '/mutu/standar/periode',
                'list_standar' => '/mutu/standar/daftar',

                // Jenis Akreditasi
                'list_lamkep' => '/mutu/referensi/akreditasi/lam-kependidikan',
                'list_lamkes' => '/mutu/referensi/akreditasi/lam-kesehatan',
                'list_lamemba' => '/mutu/referensi/akreditasi/lamemba',

                // Referensi
                'ms_validasi' => '/mutu/referensi/jenis-validasi',
                'ms_setvalidasi' => '/mutu/referensi/setting-validasi',
                'ms_levelakses' => '/mutu/referensi/akreditasi/level-akses',
                'ms_jenisbuku' => '/mutu/referensi/akreditasi/jenis-buku',
                'ms_indexkuesioner' => '/mutu/referensi/nilai-index-kuesioner',
                'ms_jenisdok' => '/mutu/referensi/jenis-dokumen',
                'ms_progpend' => '/mutu/referensi/program-pendidikan',
                'ms_jenissoalakad' => '/mutu/referensi/jenis-soal',
                'ms_responden' => '/mutu/referensi/responden',
                'ms_sethakakses' => '/mutu/referensi/setting-hak-akses',
                'list_berita' => '/mutu/pengumuman',

                // Laporan
                'repp_rekapkuesionerakad' => '/mutu/laporan/rekap-kuesioner-akademik',
                'repp_kpijabatan' => '/mutu/laporan/kpi-jabatan',
                'repp_penilaianborang' => '/mutu/laporan/penilaian-awal',
                'repp_borangchart' => '/mutu/laporan/hasil-penilaian-chart',
                'repp_hasilakhir' => '/mutu/laporan/hasil-akhir',
                'repp_beritaacara' => '/mutu/laporan/berita-acara',
                'repp_rekapkuesionernonakad' => '/mutu/laporan/rekap-kuesioner-non-akademik',
                'repp_rekapkuesionerakaddosen' => '/mutu/laporan/rekap-kuesioner-dosen',
                'repp_kpiunit' => '/mutu/laporan/rencana-mutu',
                'repp_indukdokumenkad' => '/mutu/laporan/dokumen-kadaluarsa',
                'repp_disdokumen' => '/mutu/laporan/distribusi-dokumen',
                'repp_indukdokumeneks' => '/mutu/laporan/induk-dokumen-eksternal',
                'repp_auditinternal' => '/mutu/laporan/audit-internal',
                'repp_rekapkuesioner' => '/mutu/laporan/rekap-kuesioner',
                'repp_rekomendasi' => '/mutu/laporan/rekomendasi',
                'repp_borang' => '/mutu/laporan/pengisian-borang',
                'repp_indukdokumen' => '/mutu/laporan/induk-dokumen-internal',
                'repp_penilaianakhir' => '/mutu/laporan/penilaian-akhir',
                'repp_rekapkuesionerunit' => '/mutu/laporan/rekap-kuesioner-unit',
                'repp_rekapkuesionernonakadunit' => '/mutu/laporan/rekap-kuesioner-non-akademik-unit',
                'repp_rekapkuesionernew' => '/mutu/laporan/rekap-kuesioner-baru',
                'repp_auditiso' => '/mutu/laporan/audit-iso',
                'repp_rekapkuesionerunitelearn' => '/mutu/laporan/rekap-kuesioner-elearning',
                'repp_standarbanpt' => '/mutu/laporan/indikator-ketercapaian',
            ];

            $updatedCount = 0;
            $skippedCount = 0;

            foreach ($menuMappings as $oldFile => $newFile) {
                $result = DB::connection('simmutu')
                    ->table('gate.sc_menu')
                    ->where('kodemodul', 'MUTU')
                    ->where('namafile', $oldFile)
                    ->update(['namafile' => $newFile]);

                if ($result > 0) {
                    $updatedCount += $result;
                    $this->command->info("✓ Updated: {$oldFile} → {$newFile}");
                } else {
                    $skippedCount++;
                }
            }

            DB::connection('simmutu')->commit();

            $this->command->info("\n=== Selesai ===");
            $this->command->info("Total menu diupdate: {$updatedCount}");
            $this->command->info("Total menu dilewati (tidak ditemukan): {$skippedCount}");
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            $this->command->error('Error: ' . $e->getMessage());
            Log::error('Failed to fix MUTU menu URLs', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}

