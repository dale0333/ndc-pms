<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRoleId = DB::table('roles')->where('name', 'Administrator')->value('id');

        DB::table('users')->insert([
            'username' => 'admin',
            'email' => 'admin@ndc.gov.ph',
            'password_hash' => Hash::make('password'),
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'default_role_id' => $adminRoleId,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}