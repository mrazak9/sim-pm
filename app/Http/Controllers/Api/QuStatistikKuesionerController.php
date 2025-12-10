<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuStatistikKuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class QuStatistikKuesionerController extends Controller
{
    /**
     * Get filter options
     */
    public function getFilterOptions(Request $request)
    {
        try {
            $kodegroup = $request->input('kodegroup');
            $periodequisioner = $request->input('periodequisioner');

            Log::info('QuStatistikKuesioner getFilterOptions called', [
                'kodegroup' => $kodegroup,
                'periodequisioner' => $periodequisioner
            ]);

            $data = [
                'periode' => QuStatistikKuesioner::getPeriodeList(),
                'group' => QuStatistikKuesioner::getGroupList(),
                'unit' => QuStatistikKuesioner::getUnitList(),
            ];

            // Get kuesioner list if group and periode are provided
            if (!empty($kodegroup) && !empty($periodequisioner)) {
                Log::info('Fetching kuesioner list...');
                $data['kuesioner'] = QuStatistikKuesioner::getKuesionerList($kodegroup, $periodequisioner);
                Log::info('Kuesioner list fetched', ['count' => count($data['kuesioner'])]);
            } else {
                Log::info('Skipping kuesioner list - missing kodegroup or periodequisioner');
            }

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('QuStatistikKuesioner getFilterOptions error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil filter options: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get statistik kuesioner
     */
    public function getStatistik(Request $request)
    {
        try {
            $kodequisioner = $request->input('kodequisioner');
            $kodegroup = $request->input('kodegroup');
            $periodequisioner = $request->input('periodequisioner');
            $kodeunit = $request->input('kodeunit', null);

            // Validasi parameter wajib
            if (empty($kodequisioner) || empty($kodegroup) || empty($periodequisioner)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap (kodequisioner, kodegroup, periodequisioner wajib diisi)',
                ], 400);
            }

            // Get pertanyaan kuesioner
            $questions = QuStatistikKuesioner::getKuesioner([
                'kodequisioner' => $kodequisioner
            ]);

            // Get statistik jawaban
            $statistik = QuStatistikKuesioner::getStatistikKuesioner(
                $kodequisioner,
                $kodegroup,
                $periodequisioner,
                $kodeunit
            );

            // Get total responden
            $totalResponden = QuStatistikKuesioner::getTotalResponden(
                $kodequisioner,
                $kodegroup,
                $periodequisioner,
                $kodeunit
            );

            // Get all answer items
            $answerItems = QuStatistikKuesioner::getAnswerItem();

            // Group answer items by kodeat
            $answerItemsByType = [];
            foreach ($answerItems as $item) {
                if (!isset($answerItemsByType[$item->kodeat])) {
                    $answerItemsByType[$item->kodeat] = [];
                }
                $answerItemsByType[$item->kodeat][] = $item;
            }

            // Group statistik by noquestion and kodeai
            $statistikByQuestion = [];
            foreach ($statistik as $stat) {
                if (!isset($statistikByQuestion[$stat->noquestion])) {
                    $statistikByQuestion[$stat->noquestion] = [];
                }
                $statistikByQuestion[$stat->noquestion][$stat->kodeai] = $stat->jumlah;
            }

            // Process questions with statistics
            $processedQuestions = [];
            $parentTracker = [];

            foreach ($questions as $index => $question) {
                $noquestion = $question->noquestion;
                $kodeat = $question->kodeat;

                // Get answer items for this question type
                $items = $answerItemsByType[$kodeat] ?? [];

                // Calculate statistics for each answer item
                $answerStats = [];
                foreach ($items as $item) {
                    $count = $statistikByQuestion[$noquestion][$item->kodeai] ?? 0;
                    $percentage = $totalResponden > 0 ? ($count / $totalResponden) * 100 : 0;

                    $answerStats[] = [
                        'kodeai' => $item->kodeai,
                        'valstring' => $item->valstring,
                        'valnumeric' => $item->valnumeric,
                        'count' => $count,
                        'percentage' => round($percentage, 2),
                    ];
                }

                // Track parent-child relationships
                $parentnoquestion = $question->parentnoquestion;
                if (!isset($parentTracker[$parentnoquestion])) {
                    $parentTracker[$parentnoquestion] = [
                        'first' => $noquestion,
                        'last' => $noquestion,
                        'count' => 1,
                    ];
                } else {
                    $parentTracker[$parentnoquestion]['last'] = $noquestion;
                    $parentTracker[$parentnoquestion]['count']++;
                }

                $isFirst = $parentTracker[$parentnoquestion]['first'] === $noquestion;
                $isLast = $parentTracker[$parentnoquestion]['last'] === $noquestion;

                $processedQuestions[] = [
                    'noquestion' => $noquestion,
                    'kodequestion' => $question->kodequestion,
                    'question' => $question->question,
                    'kodeat' => $kodeat,
                    'answertype' => $question->answertype,
                    'parentnoquestion' => $parentnoquestion,
                    'infoleft' => $question->infoleft,
                    'inforight' => $question->inforight,
                    'level' => self::calculateLevel($question->infoleft, $question->inforight),
                    'is_first_child' => $isFirst,
                    'is_last_child' => $isLast,
                    'answer_stats' => $answerStats,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'questions' => $processedQuestions,
                    'total_responden' => $totalResponden,
                    'kodequisioner' => $kodequisioner,
                    'namaquisioner' => $questions->first()->namaquisioner ?? '',
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('QuStatistikKuesioner getStatistik error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calculate level from nested set (infoleft/inforight)
     */
    private static function calculateLevel($infoleft, $inforight)
    {
        // Simple level calculation based on nested set
        // This is a simplified version, adjust based on your actual nested set implementation
        $range = $inforight - $infoleft;
        if ($range == 1) {
            return 0; // Leaf node
        }
        return floor(log($range, 2)); // Approximate level
    }
}
