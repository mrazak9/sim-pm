<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuRekaphasilquesioner extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.qu_rekaphasilquesioner';
    public $incrementing = false;
    public $timestamps = false;

    protected $primaryKey = null;

    protected $fillable = [
        'idperiode',
        'thnkurikulum',
        'kodeunit',
        'kodemk',
        'kelasmk',
        'nipdosen',
        'namadosen',
        'namamk',
        'jumlahpengisi',
        'jumlahmahasiswa',
        'procpengisian',
        'rata',
        'saran',
        'kelas',
    ];

    public static function getFilteredData($filters = [], $page = 1, $perPage = 20, $sortBy = 'nipdosen', $sortDir = 'asc')
    {
        $query = DB::connection('simmutu')
            ->table('mutu.qu_rekaphasilquesioner as h')
            ->leftJoin('mutu.ms_unit as u', 'u.kodeunit', '=', 'h.kodeunit')
            ->select(
                'h.*',
                'u.namaunit'
            );

        // Apply filters
        if (!empty($filters['idperiode'])) {
            $query->where('h.idperiode', $filters['idperiode']);
        }

        if (!empty($filters['kodeunit'])) {
            // Filter dengan hierarki nested set
            $unit = DB::connection('simmutu')
                ->table('mutu.ms_unit')
                ->where('kodeunit', $filters['kodeunit'])
                ->first();

            if ($unit) {
                $query->whereExists(function ($q) use ($unit) {
                    $q->select(DB::raw(1))
                        ->from('mutu.ms_unit as u2')
                        ->whereRaw('u2.kodeunit = h.kodeunit')
                        ->where('u2.infoleft', '>=', $unit->infoleft)
                        ->where('u2.inforight', '<=', $unit->inforight);
                });
            }
        }

        if (isset($filters['kelas']) && $filters['kelas'] !== '') {
            $query->where('h.kelas', $filters['kelas']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('h.namadosen', 'ILIKE', '%' . $filters['search'] . '%')
                    ->orWhere('h.namamk', 'ILIKE', '%' . $filters['search'] . '%');
            });
        }

        // Get total count
        $total = $query->count();

        // Apply sorting
        $query->orderBy('h.' . $sortBy, $sortDir);

        // Apply pagination
        $offset = ($page - 1) * $perPage;
        $data = $query->offset($offset)->limit($perPage)->get();

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
        ];
    }

    public static function tarikHasilKue($idperiode, $kodeunit)
    {
        try {
            if (empty($idperiode)) {
                throw new \Exception('Periode harus dipilih terlebih dahulu');
            }

            if (empty($kodeunit)) {
                throw new \Exception('Unit harus dipilih terlebih dahulu');
            }

            DB::connection('simmutu')->beginTransaction();

            // Get unit hierarki untuk filter dari mutu
            $unit = DB::connection('simmutu')
                ->table('mutu.ms_unit')
                ->where('kodeunit', $kodeunit)
                ->first();

            if (!$unit) {
                throw new \Exception('Unit tidak ditemukan');
            }

            // Hapus data lama berdasarkan periode dan unit hierarki
            $deletedRekap = DB::connection('simmutu')
                ->table('mutu.qu_rekaphasilquesioner')
                ->where('idperiode', $idperiode)
                ->whereExists(function ($q) use ($unit) {
                    $q->select(DB::raw(1))
                        ->from('mutu.ms_unit as u')
                        ->whereRaw('u.kodeunit = qu_rekaphasilquesioner.kodeunit')
                        ->where('u.infoleft', '>=', $unit->infoleft)
                        ->where('u.inforight', '<=', $unit->inforight);
                })
                ->delete();

            $deletedDetail = DB::connection('simmutu')
                ->table('mutu.qu_hasilquesioner')
                ->where('idperiode', $idperiode)
                ->whereExists(function ($q) use ($unit) {
                    $q->select(DB::raw(1))
                        ->from('mutu.ms_unit as u')
                        ->whereRaw('u.kodeunit = qu_hasilquesioner.kodeunit')
                        ->where('u.infoleft', '>=', $unit->infoleft)
                        ->where('u.inforight', '<=', $unit->inforight);
                })
                ->delete();

            // Tarik data detail hasil kuesioner dari SIAKAD
            // Query kompleks yang menggabungkan data dari berbagai tabel
            // Menggunakan DISTINCT ON untuk menghindari duplikasi pada primary key
            $sql = "
                SELECT DISTINCT ON (h.periode, h.thnkurikulum, h.kodeunit, h.kodemk, h.kelasmk, mj.nipdosen, h.nim, h.idsoal)
                    h.periode,
                    NULLIF(h.thnkurikulum, '')::numeric as thnkurikulum,
                    u.kodeunit,
                    h.kodemk,
                    h.kelasmk,
                    mj.nipdosen,
                    sdm.f_namalengkap(m.gelardepan, m.namadepan, m.namatengah, m.namabelakang, m.gelarbelakang) as namadosen,
                    k.namamk,
                    h.nim,
                    h.idsoal,
                    h.idpilihan,
                    p.point,
                    h.saran,
                    COALESCE(l.isonline, 0) as kelas,
                    l.jumlahpeserta as jumlahmahasiswa
                FROM akademik.ak_hasilquizbysession h
                INNER JOIN akademik.ak_mengajar mj 
                    ON mj.periode = h.periode
                    AND mj.thnkurikulum = NULLIF(h.thnkurikulum, '')::numeric
                    AND mj.kodeunit = h.kodeunit
                    AND mj.kodemk = h.kodemk
                    AND mj.kelasmk = h.kelasmk
                    AND mj.nipdosen IS NOT NULL
                LEFT JOIN sdm.ms_pegawai m ON m.idpegawai = mj.nipdosen::integer
                LEFT JOIN akademik.ak_kurikulum k 
                    ON k.thnkurikulum = NULLIF(h.thnkurikulum, '')::numeric
                    AND k.kodeunit = h.kodeunit
                    AND k.kodemk = h.kodemk
                LEFT JOIN akademik.ak_kelas l 
                    ON l.periode = h.periode
                    AND l.thnkurikulum = NULLIF(h.thnkurikulum, '')::numeric
                    AND l.kodeunit = h.kodeunit
                    AND l.kodemk = h.kodemk
                    AND l.kelasmk = h.kelasmk
                LEFT JOIN gate.ms_unit u ON u.kodeunit = h.kodeunit
                LEFT JOIN akademik.ms_pilquiz p ON p.idpilihan = h.idpilihan
                WHERE h.periode = ?
                    AND u.infoleft >= ? 
                    AND u.inforight <= ?
            ";

            $params = [$idperiode, $unit->infoleft, $unit->inforight];

            // Special case untuk periode 20192 - hanya ambil IKMKD (idjenissoal = 5)
            if ($idperiode == '20192') {
                $sql .= " AND h.idjenissoal = '5'";
            }

            $sql .= " ORDER BY h.periode, h.thnkurikulum, h.kodeunit, h.kodemk, h.kelasmk, mj.nipdosen, h.nim, h.idsoal";

            $hasilData = DB::connection('siakad')->select($sql, $params);

            $detailInserted = 0;
            $grouped = [];
            $insertedKeys = []; // Track inserted keys to avoid duplicates

            // Insert detail dan group untuk rekap
            foreach ($hasilData as $row) {
                // Skip jika nipdosen NULL (data tidak valid)
                if (empty($row->nipdosen)) {
                    continue;
                }

                // Create unique key untuk cek duplikasi
                $uniqueKey = $row->periode . '|' . $row->thnkurikulum . '|' . $row->kodeunit . '|' .
                    $row->kodemk . '|' . $row->kelasmk . '|' . $row->nipdosen . '|' .
                    $row->nim . '|' . $row->idsoal;

                // Skip jika sudah pernah di-insert
                if (isset($insertedKeys[$uniqueKey])) {
                    continue;
                }

                // Insert detail dengan error handling
                try {
                    DB::connection('simmutu')
                        ->table('mutu.qu_hasilquesioner')
                        ->insert([
                            'idperiode' => $row->periode,
                            'thnkurikulum' => $row->thnkurikulum,
                            'kodeunit' => $row->kodeunit,
                            'kodemk' => $row->kodemk,
                            'kelasmk' => $row->kelasmk,
                            'nipdosen' => $row->nipdosen,
                            'nim' => $row->nim,
                            'idsoal' => $row->idsoal,
                            'idpilihan' => $row->idpilihan,
                            'point' => $row->point,
                            'saran' => $row->saran,
                        ]);
                    $detailInserted++;
                    $insertedKeys[$uniqueKey] = true;
                } catch (\Exception $e) {
                    // Skip jika duplicate key (sudah ada di database)
                    if (strpos($e->getMessage(), '23505') === false && strpos($e->getMessage(), 'duplicate key') === false) {
                        throw $e; // Re-throw jika bukan duplicate key error
                    }
                }

                // Group untuk rekap
                $key = $row->periode . '|' . $row->thnkurikulum . '|' . $row->kodeunit . '|' .
                    $row->kodemk . '|' . $row->kelasmk . '|' . $row->nipdosen;

                if (!isset($grouped[$key])) {
                    $grouped[$key] = [
                        'idperiode' => $row->periode,
                        'thnkurikulum' => $row->thnkurikulum,
                        'kodeunit' => $row->kodeunit,
                        'kodemk' => $row->kodemk,
                        'kelasmk' => $row->kelasmk,
                        'nipdosen' => $row->nipdosen,
                        'namadosen' => $row->namadosen,
                        'namamk' => $row->namamk,
                        'kelas' => $row->kelas,
                        'jumlahmahasiswa' => $row->jumlahmahasiswa ?? 0,
                        'mahasiswa' => [],
                        'points' => [],
                        'saran' => [],
                    ];
                }

                $grouped[$key]['mahasiswa'][$row->nim] = true;
                $grouped[$key]['points'][] = $row->point;
                if (!empty($row->saran)) {
                    $grouped[$key]['saran'][] = $row->saran;
                }
            }

            // Insert rekap dengan perhitungan IKMKD
            $inserted = 0;
            foreach ($grouped as $data) {
                $jumlahPengisi = count($data['mahasiswa']);
                $rata = count($data['points']) > 0 ? array_sum($data['points']) / count($data['points']) : 0;
                $procPengisian = $data['jumlahmahasiswa'] > 0
                    ? ($jumlahPengisi / $data['jumlahmahasiswa']) * 100
                    : 0;

                // Format saran sebagai HTML list
                $saranHtml = '';
                if (count($data['saran']) > 0) {
                    $saranUnique = array_unique($data['saran']);
                    $saranHtml = '<ul>';
                    foreach ($saranUnique as $saran) {
                        $saranHtml .= '<li>' . htmlspecialchars($saran) . '</li>';
                    }
                    $saranHtml .= '</ul>';
                }

                DB::connection('simmutu')
                    ->table('mutu.qu_rekaphasilquesioner')
                    ->insert([
                        'idperiode' => $data['idperiode'],
                        'thnkurikulum' => $data['thnkurikulum'],
                        'kodeunit' => $data['kodeunit'],
                        'kodemk' => $data['kodemk'],
                        'kelasmk' => $data['kelasmk'],
                        'nipdosen' => $data['nipdosen'],
                        'namadosen' => $data['namadosen'],
                        'namamk' => $data['namamk'],
                        'jumlahpengisi' => $jumlahPengisi,
                        'jumlahmahasiswa' => $data['jumlahmahasiswa'],
                        'procpengisian' => round($procPengisian, 2),
                        'rata' => round($rata, 2),
                        'saran' => $saranHtml,
                        'kelas' => $data['kelas'],
                    ]);
                $inserted++;
            }

            DB::connection('simmutu')->commit();

            return [
                'total' => $inserted,
                'inserted' => $inserted,
                'updated' => 0,
                'deleted_rekap' => $deletedRekap,
                'deleted_detail' => $deletedDetail,
                'detail_inserted' => $detailInserted,
            ];
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            throw new \Exception('Gagal menarik data dari sistem akademik: ' . $e->getMessage());
        }
    }
}


