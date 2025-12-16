# Perbaikan Menu Modul MUTU

## Masalah

Menu di modul MUTU memiliki URL yang salah, contohnya:

- `http://127.0.0.1:8000/akreditasi` (salah)
- Seharusnya: `http://127.0.0.1:8000/mutu/akreditasi` (benar)

## Solusi

Telah dibuat seeder `FixMutuMenuUrlSeeder` yang memperbaiki 110 URL menu di database legacy (`gate.sc_menu`) untuk modul MUTU.

## Cara Menjalankan

```bash
php artisan db:seed --class=FixMutuMenuUrlSeeder
```

## Menu yang Diperbaiki

### 1. Home & Dashboard

- `home` → `/mutu/dashboard`

### 2. Akreditasi (18 menu)

- `list_periodebanpt` → `/mutu/akreditasi/periode`
- `list_borangbanpt` → `/mutu/akreditasi/butir`
- `list_isiedps` → `/mutu/akreditasi/evaluasi-diri`
- `list_butirpenilaian` → `/mutu/akreditasi/elemen-penilaian`
- `list_edisipenilaian` → `/mutu/akreditasi/edisi-penilaian`
- `list_dokumenpend` → `/mutu/akreditasi/dokumen`
- `list_evaluasidiri` → `/mutu/akreditasi/komponen-evaluasi`
- `list_banpt` → `/mutu/akreditasi/edisi`
- `list_butirbanpt` → `/mutu/akreditasi/butir`
- `list_penilaianborang` → `/mutu/akreditasi/penilaian-awal`
- `list_beritaacara` → `/mutu/akreditasi/berita-acara`
- `list_penilaianakhir` → `/mutu/akreditasi/penilaian-akhir`
- `list_rekomendasi` → `/mutu/akreditasi/rekomendasi`
- `list_assesor` → `/mutu/akreditasi/tim-auditor`
- `list_hasilakhir` → `/mutu/akreditasi/hasil-akhir`
- `list_lkpt` → `/mutu/akreditasi/lkpt`
- `list_lkps` → `/mutu/akreditasi/lkps`

### 3. KPI & Rencana Mutu (10 menu)

- `list_mappingindikatorkpi` → `/mutu/kpi/mapping-indikator`
- `list_indikatorkpijabatan` → `/mutu/kpi/indikator-jabatan`
- `list_templateindikatorjabatan` → `/mutu/kpi/mapping-jabatan`
- `list_kpiindikator` → `/mutu/kpi/indikator`
- `list_periodekpi` → `/mutu/kpi/periode`
- `list_perencanaan_kpiunit` → `/mutu/kpi/perencanaan`
- `list_capaiankpiunit` → `/mutu/kpi/capaian`
- `list_periodekpijabatan` → `/mutu/kpi/periode-jabatan`
- `list_perencanaankpijabatan` → `/mutu/kpi/perencanaan-jabatan`
- `list_capaiankpijabatan` → `/mutu/kpi/capaian-jabatan`

### 4. Manajemen Dokumen (3 menu)

- `list_usulandokeks` → `/mutu/dokumen/eksternal`
- `list_usulandok` → `/mutu/dokumen/internal`
- `list_detaildok` → `/mutu/dokumen/detail`

### 5. Audit (15 menu)

- `list_biro` → `/mutu/audit/badan-sertifikasi`
- `list_biroiso` → `/mutu/audit/badan-sertifikasi-iso`
- `list_auditor` → `/mutu/audit/sk-auditor`
- `list_auditoriso` → `/mutu/audit/sk-auditor-iso`
- `list_auditorbertugas` → `/mutu/audit/surat-tugas`
- `list_auperiode` → `/mutu/audit/periode`
- `list_auperiodeiso` → `/mutu/audit/periode-iso`
- `list_uploadaudit` → `/mutu/audit/form`
- `list_uploadauditiso` → `/mutu/audit/form-iso`
- `list_auhasilaudit` → `/mutu/audit/laporan`
- `list_auhasilauditiso` → `/mutu/audit/laporan-iso`
- `list_aurekapaudit` → `/mutu/audit/rekap`
- `list_aurekapauditiso` → `/mutu/audit/rekap-iso`
- `list_sertifikatext` → `/mutu/audit/sertifikasi-eksternal`
- `list_auditext` → `/mutu/audit/audit-eksternal`
- `list_checklist` → `/mutu/audit/checklist`

### 6. Kuesioner (10 menu)

- `list_kuesionerakad` → `/mutu/kuesioner/soal-akademik`
- `list_hasilkuesionerakad` → `/mutu/kuesioner/hasil-akademik`
- `list_periodekuesioner` → `/mutu/kuesioner/periode`
- `list_kuesionernonakademik` → `/mutu/kuesioner/daftar-non-akademik`
- `list_kueanswresult` → `/mutu/kuesioner/hasil`
- `list_kuestatsnakad` → `/mutu/kuesioner/statistika`
- `list_hasilkuesionerakadelearn` → `/mutu/kuesioner/hasil-elearning`
- `list_jawaban` → `/mutu/kuesioner/tipe-jawaban`
- `ms_periodequeakad` → `/mutu/kuesioner/periode-akademik`
- `list_pertanyaan` → `/mutu/kuesioner/pertanyaan`

### 7. Program Kerja (7 menu)

- `list_sasaran` → `/mutu/program/sasaran`
- `list_programrenop` → `/mutu/program/rencana-operasional`
- `list_programiku` → `/mutu/program/iku`
- `list_programrenstra` → `/mutu/program/rencana-strategis`
- `list_programrenopevaluasi` → `/mutu/program/rencana-operasional-evaluasi`
- `list_program` → `/mutu/program/daftar`
- `list_indikator` → `/mutu/program/indikator`

### 8. Standar Mutu (5 menu)

- `list_standarbanpt` → `/mutu/standar/indikator-spmi`
- `list_standarotomasi` → `/mutu/standar/indikator-otomasi`
- `list_standarbanptevaluasi` → `/mutu/standar/evaluasi`
- `list_periode` → `/mutu/standar/periode`
- `list_standar` → `/mutu/standar/daftar`

### 9. Jenis Akreditasi (3 menu)

- `list_lamkep` → `/mutu/referensi/akreditasi/lam-kependidikan`
- `list_lamkes` → `/mutu/referensi/akreditasi/lam-kesehatan`
- `list_lamemba` → `/mutu/referensi/akreditasi/lamemba`

### 10. Referensi (14 menu)

- `ms_validasi` → `/mutu/referensi/jenis-validasi`
- `ms_setvalidasi` → `/mutu/referensi/setting-validasi`
- `ms_levelakses` → `/mutu/referensi/akreditasi/level-akses`
- `ms_jenisbuku` → `/mutu/referensi/akreditasi/jenis-buku`
- `ms_indexkuesioner` → `/mutu/referensi/nilai-index-kuesioner`
- `ms_jenisdok` → `/mutu/referensi/jenis-dokumen`
- `ms_progpend` → `/mutu/referensi/program-pendidikan`
- `ms_jenissoalakad` → `/mutu/referensi/jenis-soal`
- `ms_responden` → `/mutu/referensi/responden`
- `ms_sethakakses` → `/mutu/referensi/setting-hak-akses`
- `list_unit` → `/mutu/master-data/unit-kerja`
- `list_rekanan` → `/mutu/master-data/rekanan`
- `list_berita` → `/mutu/pengumuman`
- `list_mr` → `/mutu/master-data/manajemen-representatif`

### 11. Laporan (25 menu)

- `repp_rekapkuesionerakad` → `/mutu/laporan/rekap-kuesioner-akademik`
- `repp_kpijabatan` → `/mutu/laporan/kpi-jabatan`
- `repp_penilaianborang` → `/mutu/laporan/penilaian-awal`
- `repp_borangchart` → `/mutu/laporan/hasil-penilaian-chart`
- `repp_hasilakhir` → `/mutu/laporan/hasil-akhir`
- `repp_beritaacara` → `/mutu/laporan/berita-acara`
- `repp_rekapkuesionernonakad` → `/mutu/laporan/rekap-kuesioner-non-akademik`
- `repp_rekapkuesionerakaddosen` → `/mutu/laporan/rekap-kuesioner-dosen`
- `repp_kpiunit` → `/mutu/laporan/rencana-mutu`
- `repp_indukdokumenkad` → `/mutu/laporan/dokumen-kadaluarsa`
- `repp_disdokumen` → `/mutu/laporan/distribusi-dokumen`
- `repp_indukdokumeneks` → `/mutu/laporan/induk-dokumen-eksternal`
- `repp_auditinternal` → `/mutu/laporan/audit-internal`
- `repp_rekapkuesioner` → `/mutu/laporan/rekap-kuesioner`
- `repp_rekomendasi` → `/mutu/laporan/rekomendasi`
- `repp_borang` → `/mutu/laporan/pengisian-borang`
- `repp_indukdokumen` → `/mutu/laporan/induk-dokumen-internal`
- `repp_penilaianakhir` → `/mutu/laporan/penilaian-akhir`
- `repp_rekapkuesionerunit` → `/mutu/laporan/rekap-kuesioner-unit`
- `repp_rekapkuesionernonakadunit` → `/mutu/laporan/rekap-kuesioner-non-akademik-unit`
- `repp_rekapkuesionernew` → `/mutu/laporan/rekap-kuesioner-baru`
- `repp_auditiso` → `/mutu/laporan/audit-iso`
- `repp_rekapkuesionerunitelearn` → `/mutu/laporan/rekap-kuesioner-elearning`
- `repp_standarbanpt` → `/mutu/laporan/indikator-ketercapaian`

## Catatan Penting

### Layout yang Digunakan

Modul MUTU menggunakan `MainLayout.vue` yang memiliki sidebar dengan menu hardcoded. Menu dari database (`gate.sc_menu`) digunakan untuk:

- Modul ADMIN menggunakan `AdminLayout.vue` dengan `kodemodul: 'ADMIN'`
- Modul Dashboard menggunakan `DashboardLayout.vue` dengan menu hardcoded

### Struktur Database

Menu disimpan di database legacy dengan struktur:

- Tabel: `gate.sc_menu`
- Koneksi: `legacy`
- Field penting:
  - `kodemodul`: Kode modul (MUTU, ADMIN, dll)
  - `namamenu`: Nama menu yang ditampilkan
  - `namafile`: URL/path menu
  - `idmenuparent`: ID parent menu (untuk submenu)
  - `infoleft`, `inforight`: Nested set untuk hierarki menu
  - `levelmenu`: Level kedalaman menu

### Langkah Selanjutnya

Jika ingin menggunakan menu dari database untuk modul MUTU, perlu:

1. Membuat layout baru atau memodifikasi `MainLayout.vue`
2. Menambahkan fungsi `loadNavigationMenu` dengan `kodemodul: 'MUTU'`
3. Mengubah sidebar dari hardcoded menjadi dinamis dari database

## Hasil

✅ 110 menu berhasil diperbaiki
❌ 1 menu dilewati (tidak ditemukan di database)

Semua URL menu di modul MUTU sekarang sudah memiliki prefix `/mutu` yang benar.
