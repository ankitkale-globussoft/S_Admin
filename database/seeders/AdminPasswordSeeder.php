<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminPasswordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::first();
        if ($admin) {
            $admin->password = Hash::make('123456');
            $admin->save();
            $this->command->info('Admin password updated successfully.');
        } else {
            $this->command->error('No admin user found.');
        }
    }
}
