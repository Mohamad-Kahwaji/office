<?php

namespace Database\Seeders;

use App\Models\SuperAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        SuperAdmin::updateOrCreate(
            ['email' => 'superadmin@sy.com'],
            [
                'name'     => 'مدير النظام',
                'password' => Hash::make('Admin@12345'),
            ]
        );
    }
}
