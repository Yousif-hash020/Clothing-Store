<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class TestAdminGuard extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:admin-guard';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test admin guard configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('Testing admin guard configuration...');
            
            // Test if we can access the admin guard
            $guard = Auth::guard('admin');
            $this->info('✓ Admin guard accessed successfully');
            
            // Test if we can count admins
            $adminCount = Admin::count();
            $this->info("✓ Found {$adminCount} admin(s) in database");
            
            // List available guards
            $this->info('Available guards:');
            foreach (config('auth.guards') as $name => $config) {
                $this->line("  - {$name}: {$config['driver']} driver with {$config['provider']} provider");
            }
            
            // List available providers
            $this->info('Available providers:');
            foreach (config('auth.providers') as $name => $config) {
                $this->line("  - {$name}: {$config['driver']} driver with model {$config['model']}");
            }
            
            $this->info('✓ Admin guard configuration test completed successfully!');
            
        } catch (\Exception $e) {
            $this->error('✗ Error testing admin guard: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
        }
    }
}
