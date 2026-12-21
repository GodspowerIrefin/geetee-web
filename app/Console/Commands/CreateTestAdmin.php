<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class CreateTestAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test admin account';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $admin = Admin::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Test Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->info('Test admin created successfully!');
        $this->info('Email: admin@test.com');
        $this->info('Password: password');
        
        return 0;
    }
}
