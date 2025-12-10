<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuHasilKuesioner extends Model
{
    protected $connection = 'legacy';
    public $timestamps = false;

    /**
     * Get list kuesioner dengan akses berdasarkan group, periode, dan unit
     */
    public static function getAksesKuesioner($filters = [])
    {
        // Validasi filter wajib
        if (empty($filters['kodegroup']) || empty($filters['periodequisioner'])) {
            return [];
        }

        $kodegroup = $filters['kodegroup'];
        $periodequisioner = $filters['periodequisioner'];
        $kodeunit = $filters['kodeunit'] ?? null;

        try {
            // Step 1: Ambil kuesioner dari periode detail
            Log::info('Step 1: Query qu_periodedetail');
            $query = DB::connection('legacy')
                ->table('mutu.qu_periodedetail as pd')
                ->join('mutu.qu_quisioner as k', 'pd.kodequisioner', '=', 'k.kodequisioner')
                ->select(
                    'k.kodequisioner',
                    'k.namaquisioner'
                )
                ->where('pd.periodequisioner', $periodequisioner)
                ->distinct();

            // Search filter
            if (!empty($filters['search'])) {
                $query->where(function ($q) use ($filters) {
                    $q->where('k.kodequisioner', 'ILIKE', '%' . $filters['search'] . '%')
                        ->orWhere('k.namaquisioner', 'ILIKE', '%' . $filters['search'] . '%');
                });
            }

            // Log the SQL query for debugging
            $sql = $query->toSql();
            $bindings = $query->getBindings();
            Log::info('QuHasilKuesioner SQL:', ['sql' => $sql, 'bindings' => $bindings]);

            $results = $query->get();
            Log::info('Step 1 Success: Found ' . count($results) . ' kuesioner');
        } catch (\Exception $e) {
            Log::error('Step 1 Failed: ' . $e->getMessage());
            throw $e;
        }

        // Process each result
        $processedResults = [];
        foreach ($results as $index => $result) {
            try {
                Log::info("Step 2.{$index}: Processing kuesioner {$result->kodequisioner}");

                // Hitung jumlah responden dari qu_resultrespondendetail
                $countQuery = DB::connection('legacy')
                    ->table('mutu.qu_resultrespondendetail as rrd')
                    ->where('rrd.kodequisioner', $result->kodequisioner)
                    ->where('rrd.periodequisioner', $periodequisioner);

                // Filter by kodeunit if provided
                if (!empty($kodeunit)) {
                    $countQuery->where('rrd.kodeunit', $kodeunit);
                }

                Log::info("Count query SQL: " . $countQuery->toSql());
                $jumlahResponden = $countQuery->count();
                Log::info("Found {$jumlahResponden} responden");

                // Skip jika tidak ada responden
                if ($jumlahResponden == 0) {
                    Log::info("Skipping - no responden");
                    continue;
                }

                $result->kodegroup = $kodegroup;
                $result->periodequisioner = $periodequisioner;
                $result->kodeunit = $kodeunit;
                $result->jumlahresponden = $jumlahResponden;

                // Calculate hasil
                Log::info("Step 3.{$index}: Calculating hasil");
                $hasilData = self::calculateHasilSummary(
                    $result->kodequisioner,
                    $kodegroup,
                    $periodequisioner,
                    $kodeunit
                );
                $result->hasil_angka = $hasilData['index_angka'];
                $result->hasil_huruf = $hasilData['index_huruf'];
                Log::info("Hasil calculated: {$result->hasil_angka} ({$result->hasil_huruf})");

                $processedResults[] = $result;
            } catch (\Exception $e) {
                Log::error("Step 2/3.{$index} Failed for {$result->kodequisioner}: " . $e->getMessage());
                // Continue to next item instead of throwing
                continue;
            }
        }

        Log::info('Final: Returning ' . count($processedResults) . ' results');
        return $processedResults;
    }

    /**
     * Calculate hasil summary (index angka & huruf) without full detail
     */
    private static function calculateHasilSummary($kodequisioner, $kodegroup, $periodequisioner, $kodeunit)
    {
        // Get rata-rata per pertanyaan
        $hasil = DB::connection('legacy')
            ->table('mutu.qu_quisionerdetail as qd')
            ->join('mutu.qu_question as qq', 'qd.noquestion', '=', 'qq.noquestion')
            ->leftJoin('mutu.qu_resultrespondendetail as rrd', function ($join) use ($kodequisioner, $kodegroup, $periodequisioner, $kodeunit) {
                $join->on('qd.noquestion', '=', 'rrd.noquestion')
                    ->where('rrd.kodequisioner', $kodequisioner)
                    ->where('rrd.kodegroup', $kodegroup)
                    ->where('rrd.periodequisioner', $periodequisioner)
                    ->where('rrd.kodeunit', $kodeunit);
            })
            ->select(
                'qq.noquestion',
                DB::raw('AVG(CAST(rrd.valnumeric AS DECIMAL(10,2))) as rata_rata')
            )
            ->where('qd.kodequisioner', $kodequisioner)
            ->groupBy('qq.noquestion')
            ->get();

        // Hitung index akhir: Σ(rata-rata) / jumlah_pertanyaan
        $totalRataRata = 0;
        $jumlahPertanyaan = 0;

        foreach ($hasil as $row) {
            if ($row->rata_rata !== null) {
                $totalRataRata += $row->rata_rata;
                $jumlahPertanyaan++;
            }
        }

        $indexAngka = $jumlahPertanyaan > 0 ? $totalRataRata / $jumlahPertanyaan : 0;
        $indexHuruf = self::getIndexHuruf($indexAngka);

        return [
            'index_angka' => round($indexAngka, 2),
            'index_huruf' => $indexHuruf,
        ];
    }

    /**
     * Get hasil kuesioner dengan detail per pertanyaan
     */
    public static function getHasilKuesioner($kodequisioner, $kodegroup, $periodequisioner, $kodeunit)
    {
        $hasil = DB::connection('legacy')
            ->table('mutu.qu_quisionerdetail as qd')
            ->join('mutu.qu_question as qq', 'qd.noquestion', '=', 'qq.noquestion')
            ->leftJoin('mutu.qu_resultrespondendetail as rrd', function ($join) use ($kodequisioner, $kodegroup, $periodequisioner, $kodeunit) {
                $join->on('qd.noquestion', '=', 'rrd.noquestion')
                    ->where('rrd.kodequisioner', $kodequisioner)
                    ->where('rrd.kodegroup', $kodegroup)
                    ->where('rrd.periodequisioner', $periodequisioner)
                    ->where('rrd.kodeunit', $kodeunit);
            })
            ->select(
                'qq.noquestion',
                'qq.kodequestion',
                'qq.question',
                'qd.bobot',
                DB::raw('AVG(CAST(rrd.valnumeric AS DECIMAL(10,2))) as rata_rata'),
                DB::raw('AVG(CAST(rrd.valnumeric AS DECIMAL(10,2))) * qd.bobot * 25 as nilai_total')
            )
            ->where('qd.kodequisioner', $kodequisioner)
            ->groupBy('qq.noquestion', 'qq.kodequestion', 'qq.question', 'qd.bobot')
            ->orderBy('qq.noquestion')
            ->get();

        // Hitung index total
        $totalRataRata = $hasil->sum('rata_rata');
        $jumlahPertanyaan = $hasil->count();
        $indexAngka = $jumlahPertanyaan > 0 ? $totalRataRata / $jumlahPertanyaan : 0;

        // Get index huruf
        $indexHuruf = self::getIndexHuruf($indexAngka);

        return [
            'detail' => $hasil,
            'total_rata_rata' => $totalRataRata,
            'jumlah_pertanyaan' => $jumlahPertanyaan,
            'index_angka' => round($indexAngka, 2),
            'index_huruf' => $indexHuruf,
        ];
    }

    /**
     * Get saran dari responden
     */
    public static function getSaranRekap($kodequisioner, $kodegroup, $periodequisioner, $kodeunit)
    {
        // Untuk sementara return empty array karena struktur tabel tidak jelas
        // Bisa diimplementasikan nanti setelah struktur tabel jelas
        return [];
    }

    /**
     * Convert nilai angka ke index huruf
     */
    private static function getIndexHuruf($nilaiAngka)
    {
        $index = DB::connection('legacy')
            ->table('mutu.ms_indexkuesioner')
            ->where('minnilai', '<=', $nilaiAngka)
            ->where('maknilai', '>=', $nilaiAngka)
            ->first();

        return $index ? $index->kodeindex : '-';
    }

    /**
     * Get list periode kuesioner
     */
    public static function getPeriodeList()
    {
        return DB::connection('legacy')
            ->table('mutu.qu_periodequisioner')
            ->select('periodequisioner', 'namaperiodequisioner')
            ->where('isaktif', 'Y')
            ->orderBy('periodequisioner', 'desc')
            ->get();
    }

    /**
     * Get list group responden
     */
    public static function getGroupList()
    {
        return [
            ['kodegroup' => 'M', 'namagroup' => 'Mahasiswa'],
            ['kodegroup' => 'P', 'namagroup' => 'Pegawai'],
            ['kodegroup' => 'T', 'namagroup' => 'Tendik'],
            ['kodegroup' => 'D', 'namagroup' => 'Dosen'],
            ['kodegroup' => 'R', 'namagroup' => 'Rekanan'],
        ];
    }

    /**
     * Get list unit kerja (untuk group M dan P)
     */
    public static function getUnitList()
    {
        return DB::connection('legacy')
            ->table('mutu.ms_unit')
            ->select('kodeunit', 'namaunit')
            ->orderBy('namaunit')
            ->get();
    }
}
