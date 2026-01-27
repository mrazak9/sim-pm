<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestLegacyConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:test-connection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test connection to legacy database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing database connections...');
        $this->newLine();

        // Test New Database
        $this->info('1. Testing NEW database connection (sim_pm)...');
        try {
            $newDb = config('database.connections.pgsql.database');
            $count = \DB::connection('pgsql')->table('users')->count();
            $this->info("   ✓ Connected to: {$newDb}");
            $this->info("   ✓ Users count: {$count}");
        } catch (\Exception $e) {
            $this->error("   ✗ Failed: " . $e->getMessage());
            return 1;
        }

        $this->newLine();

        // Test Legacy Database
        $this->info('2. Testing LEGACY database connection (simmutunewver)...');
        try {
            $legacyDb = config('database.connections.simmutu.database');
            $this->info("   ✓ Connected to: {$legacyDb}");

            // List tables
            $tables = \DB::connection('simmutu')
                ->select("SELECT tablename FROM pg_tables WHERE schemaname = 'public' ORDER BY tablename");

            $this->info("   ✓ Found " . count($tables) . " tables");

            // Show first 10 tables
            $this->newLine();
            $this->info('   First 10 tables:');
            foreach (array_slice($tables, 0, 10) as $table) {
                $this->line("   - {$table->tablename}");
            }

            // Try to count records from a common table
            $this->newLine();
            $this->info('3. Checking common tables...');

            $commonTables = ['users', 'user', 'pengguna', 'pegawai'];
            foreach ($commonTables as $tableName) {
                try {
                    $count = \DB::connection('simmutu')->table($tableName)->count();
                    $this->info("   ✓ Table '{$tableName}': {$count} records");
                    break;
                } catch (\Exception $e) {
                    // Table doesn't exist, continue
                    continue;
                }
            }
        } catch (\Exception $e) {
            $this->error("   ✗ Failed: " . $e->getMessage());
            $this->newLine();
            $this->warn('Please check your .env configuration:');
            $this->line('SIMMUTU_DB_CONNECTION=' . env('SIMMUTU_DB_CONNECTION'));
            $this->line('SIMMUTU_DB_HOST=' . env('SIMMUTU_DB_HOST'));
            $this->line('SIMMUTU_DB_PORT=' . env('SIMMUTU_DB_PORT'));
            $this->line('SIMMUTU_DB_DATABASE=' . env('SIMMUTU_DB_DATABASE'));
            $this->line('SIMMUTU_DB_USERNAME=' . env('SIMMUTU_DB_USERNAME'));
            return 1;
        }

        $this->newLine();
        $this->info('✓ All connections successful!');
        $this->info('You can now proceed with migration analysis.');

        return 0;
    }
}

