<?php

namespace App\Console\Commands;

use App\Models\Module;
use App\Models\User;
use App\Models\UserModuleRole;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class SetupModuleSystem extends Command
{
    protected $signature = 'module:setup {--demo : Create demo data}';
    protected $description = 'Setup module and role system';

    public function handle()
    {
        $this->info('Setting up module system...');

        // Run migrations
        $this->call('migrate');

        // Seed modules
        $this->info('Seeding modules...');
        $this->call('db:seed', ['--class' => 'ModuleSeeder']);

        // Create basic roles if they don't exist
        $this->info('Creating basic roles...');
        $roles = [
            'super-admin' => 'Super Administrator',
            'admin' => 'Administrator',
            'unit-head' => 'Kepala Unit',
            'auditor' => 'Auditor',
            'staff' => 'Staff',
            'user' => 'User',
        ];

        foreach ($roles as $name => $displayName) {
            Role::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['name' => $name]
            );
            $this->line("✓ Role: {$displayName}");
        }

        // Create demo data if requested
        if ($this->option('demo')) {
            $this->info('Creating demo data...');
            $this->createDemoData();
        }

        $this->info('✅ Module system setup complete!');
        $this->newLine();
        $this->info('Next steps:');
        $this->line('1. Assign module access to users via: /admin/user-module-roles');
        $this->line('2. Users can select modules at: /module-selection');
        $this->line('3. Protect routes with: middleware("module.session")');

        return 0;
    }

    private function createDemoData()
    {
        // Create demo user if doesn't exist
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );

        $this->line("✓ Demo user: demo@example.com / password");

        // Get modules and roles
        $modules = Module::all();
        $adminRole = Role::where('name', 'admin')->first();
        $staffRole = Role::where('name', 'staff')->first();

        // Assign access to all modules
        foreach ($modules as $module) {
            UserModuleRole::firstOrCreate([
                'user_id' => $user->id,
                'module_id' => $module->id,
                'role_id' => $adminRole->id,
                'unit_kerja_id' => null,
            ], [
                'granted_at' => now(),
            ]);

            $this->line("✓ Assigned {$module->name} to demo user");
        }
    }
}
