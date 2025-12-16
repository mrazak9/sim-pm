<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestLoginStatistics extends Command
{
    protected $signature = 'test:login-statistics';
    protected $description = 'Test login statistics query';

    public function handle()
    {
        $this->info('Testing Login Statistics Query');
        $this->info(str_repeat('=', 60));
        $this->newLine();

        try {
            // Test 1: Raw query dengan GROUP BY
            $this->info('1. Raw Query with GROUP BY:');
            $rawData = DB::connection('gate')
                ->select("
                    SELECT t_logintime::date as date, COUNT(*) as count
                    FROM sc_usersession
                    WHERE t_logintime::date >= current_date - 13
                    GROUP BY t_logintime::date
                    ORDER BY t_logintime::date ASC
                ");

            $this->table(['Date', 'Count'], array_map(function ($row) {
                return [$row->date, $row->count];
            }, $rawData));

            // Test 2: Check specific date
            $this->newLine();
            $this->info('2. Specific Date (2025-12-02):');
            $specificDate = DB::connection('gate')
                ->select("
                    SELECT t_logintime::date as date, COUNT(*) as count
                    FROM sc_usersession
                    WHERE t_logintime::date = '2025-12-02'
                    GROUP BY t_logintime::date
                ");

            if (count($specificDate) > 0) {
                $this->line("  Date: {$specificDate[0]->date}, Count: {$specificDate[0]->count}");
            } else {
                $this->line("  No data found");
            }

            // Test 3: Sample records for 2025-12-02
            $this->newLine();
            $this->info('3. Sample Records for 2025-12-02:');
            $samples = DB::connection('gate')
                ->table('sc_usersession')
                ->whereRaw("t_logintime::date = '2025-12-02'")
                ->limit(5)
                ->get(['t_username', 't_logintime']);

            $this->line("  Total records: " . $samples->count());
            foreach ($samples as $sample) {
                $this->line("  - User: {$sample->t_username}, Time: {$sample->t_logintime}");
            }

            // Test 4: Total count without GROUP BY
            $this->newLine();
            $this->info('4. Total Count (14 days, no GROUP BY):');
            $totalCount = DB::connection('gate')
                ->table('sc_usersession')
                ->whereRaw("t_logintime::date >= current_date - 13")
                ->count();
            $this->line("  Total: $totalCount");

            $this->newLine();
            $this->info('Test completed successfully!');
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
