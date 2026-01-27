<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuStatistikKuesioner extends Model
{
    protected $connection = 'simmutu';
    public $timestamps = false;

    /**
     * Get list kuesioner dengan filter
     */
    public static function getKuesioner($filters = [])
    {
        $query = DB::connection('simmutu')
            ->table('mutu.qu_quisioner as k')
            ->join('mutu.qu_quisionerdetail as qd', 'k.kodequisioner', '=', 'qd.kodequisioner')
            ->join('mutu.qu_question as q', 'qd.noquestion', '=', 'q.noquestion')
            ->leftJoin('mutu.ms_answertype as at', 'q.kodeat', '=', 'at.kodeat')
            ->select(
                'k.kodequisioner',
                'k.namaquisioner',
                'q.noquestion',
                'q.kodequestion',
                'q.question',
                'q.kodeat',
                'q.parentnoquestion',
                'q.infoleft',
                'q.inforight',
                'at.answertype',
                'at.kodeac'
            )
            ->orderBy('q.infoleft');

        // Filter by kodequisioner
        if (!empty($filters['kodequisioner'])) {
            $query->where('k.kodequisioner', $filters['kodequisioner']);
        }

        return $query->get();
    }

    /**
     * Get statistik kuesioner per pertanyaan
     */
    public static function getStatistikKuesioner($kodequisioner, $kodegroup, $periodequisioner, $kodeunit = null)
    {
        // Map kodegroup ke jnsresponden
        $jnsresponden = self::mapKodegroupToJnsresponden($kodegroup);

        $query = DB::connection('simmutu')
            ->table('mutu.qu_resultrespondendetail as rrd')
            ->join('mutu.qu_resultresponden as rr', 'rrd.idresultresponden', '=', 'rr.idresultresponden')
            ->select(
                'rrd.noquestion',
                'rrd.kodeai',
                DB::raw('COUNT(*) as jumlah')
            )
            ->where('rr.kodequisioner', $kodequisioner)
            ->where('rr.periodequisioner', $periodequisioner)
            ->where('rr.jnsresponden', $jnsresponden)
            ->groupBy('rrd.noquestion', 'rrd.kodeai');

        // Filter by kodeunit if provided
        if (!empty($kodeunit)) {
            $query->where('rr.kodeunit', $kodeunit);
        }

        return $query->get();
    }

    /**
     * Get total responden
     */
    public static function getTotalResponden($kodequisioner, $kodegroup, $periodequisioner, $kodeunit = null)
    {
        // Map kodegroup ke jnsresponden
        $jnsresponden = self::mapKodegroupToJnsresponden($kodegroup);

        $query = DB::connection('simmutu')
            ->table('mutu.qu_resultresponden as rr')
            ->where('rr.kodequisioner', $kodequisioner)
            ->where('rr.periodequisioner', $periodequisioner)
            ->where('rr.jnsresponden', $jnsresponden);

        // Filter by kodeunit if provided
        if (!empty($kodeunit)) {
            $query->where('rr.kodeunit', $kodeunit);
        }

        return $query->count();
    }

    /**
     * Get answer items per tipe jawaban
     */
    public static function getAnswerItem($kodeat = null)
    {
        $query = DB::connection('simmutu')
            ->table('mutu.ms_answeritem as ai')
            ->join('mutu.ms_answertype as at', 'ai.kodeat', '=', 'at.kodeat')
            ->select(
                'ai.kodeai',
                'ai.kodeat',
                'ai.valstring',
                'ai.valnumeric',
                'at.answertype'
            )
            ->orderBy('ai.kodeat')
            ->orderBy('ai.valnumeric');

        if (!empty($kodeat)) {
            $query->where('ai.kodeat', $kodeat);
        }

        return $query->get();
    }

    /**
     * Get list kuesioner untuk dropdown
     */
    public static function getKuesionerList($kodegroup, $periodequisioner)
    {
        // Map kodegroup ke jnsresponden
        $jnsresponden = self::mapKodegroupToJnsresponden($kodegroup);

        $query = DB::connection('simmutu')
            ->table('mutu.qu_quisioner as k')
            ->join('mutu.qu_aksesquis as aq', 'k.kodequisioner', '=', 'aq.kodequisioner')
            ->join('mutu.qu_resultresponden as rr', 'k.kodequisioner', '=', 'rr.kodequisioner')
            ->select(
                'k.kodequisioner',
                'k.namaquisioner'
            )
            ->where('aq.kodegroup', $kodegroup)
            ->where('rr.periodequisioner', $periodequisioner)
            ->where('rr.jnsresponden', $jnsresponden)
            ->distinct()
            ->orderBy('k.kodequisioner');

        // Log query for debugging
        \Log::info('QuStatistikKuesioner getKuesionerList', [
            'kodegroup' => $kodegroup,
            'periodequisioner' => $periodequisioner,
            'jnsresponden' => $jnsresponden,
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings()
        ]);

        $results = $query->get();

        \Log::info('QuStatistikKuesioner getKuesionerList results', [
            'count' => count($results),
            'data' => $results
        ]);

        return $results;
    }

    /**
     * Map kodegroup ke jnsresponden
     */
    private static function mapKodegroupToJnsresponden($kodegroup)
    {
        $mapping = [
            'M' => 'M',  // Mahasiswa
            'P' => 'D',  // Pegawai -> Dosen
            'T' => 'T',  // Tendik
            'D' => 'D',  // Dosen
            'R' => 'R',  // Rekanan
        ];

        return $mapping[$kodegroup] ?? $kodegroup;
    }

    /**
     * Get list periode kuesioner
     */
    public static function getPeriodeList()
    {
        return DB::connection('simmutu')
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
     * Get list unit kerja
     */
    public static function getUnitList()
    {
        return DB::connection('simmutu')
            ->table('mutu.ms_unit')
            ->select('kodeunit', 'namaunit')
            ->orderBy('namaunit')
            ->get();
    }
}


