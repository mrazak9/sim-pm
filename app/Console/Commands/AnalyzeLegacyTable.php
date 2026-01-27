<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AnalyzeLegacyTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:analyze {table} {--schema=gate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyze legacy table structure and data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $table = $this->argument('table');
        $schema = $this->option('schema');

        $this->info("Analyzing table: {$schema}.{$table}");
        $this->newLine();

        try {
            // Get table structure
            $this->info('1. Table Structure:');
            $columns = \DB::connection('simmutu')->select(
                "SELECT column_name, data_type, character_maximum_length, is_nullable, column_default 
                FROM information_schema.columns 
                WHERE table_schema = ? AND table_name = ? 
                ORDER BY ordinal_position",
                [$schema, $table]
            );

            if (empty($columns)) {
                $this->error("Table {$schema}.{$table} not found!");
                return 1;
            }

            $this->table(
                ['Column', 'Type', 'Length', 'Nullable', 'Default'],
                array_map(function ($col) {
                    return [
                        $col->column_name,
                        $col->data_type,
                        $col->character_maximum_length ?? '-',
                        $col->is_nullable,
                        $col->column_default ?? '-',
                    ];
                }, $columns)
            );

            // Count records
            $this->newLine();
            $this->info('2. Data Statistics:');
            $count = \DB::connection('simmutu')->table("{$schema}.{$table}")->count();
            $this->info("   Total records: {$count}");

            // Sample data
            if ($count > 0) {
                $this->newLine();
                $this->info('3. Sample Data (first 5 records):');
                $samples = \DB::connection('simmutu')->table("{$schema}.{$table}")->limit(5)->get();

                if ($samples->count() > 0) {
                    $headers = array_keys((array)$samples->first());
                    $rows = $samples->map(function ($row) {
                        return array_map(function ($val) {
                            return is_string($val) && strlen($val) > 50
                                ? substr($val, 0, 47) . '...'
                                : $val;
                        }, (array)$row);
                    })->toArray();

                    $this->table($headers, $rows);
                }
            }

            // Check for NULL values
            $this->newLine();
            $this->info('4. NULL Value Check:');
            $hasNulls = false;
            foreach ($columns as $column) {
                $nullCount = \DB::connection('simmutu')
                    ->table("{$schema}.{$table}")
                    ->whereNull($column->column_name)
                    ->count();

                if ($nullCount > 0) {
                    $this->warn("   {$column->column_name}: {$nullCount} NULL values");
                    $hasNulls = true;
                }
            }
            if (!$hasNulls) {
                $this->info('   ✓ No NULL values found');
            }

            $this->newLine();
            $this->info('✓ Analysis complete!');

            return 0;
        } catch (\Exception $e) {
            $this->error("Analysis failed: " . $e->getMessage());
            return 1;
        }
    }
}

