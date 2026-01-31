<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrator', 'description' => 'Full system access', 'is_system_role' => true],
            ['name' => 'Staff', 'description' => 'Regular staff member', 'is_system_role' => true],
            ['name' => 'Project Officer', 'description' => 'Manages assigned projects', 'is_system_role' => true],
            ['name' => 'Supervisor', 'description' => 'Supervises project officers', 'is_system_role' => true],
            ['name' => 'Workgroup Head', 'description' => 'Heads a workgroup', 'is_system_role' => true],
            ['name' => 'ManCom', 'description' => 'Management Committee member', 'is_system_role' => true],
            ['name' => 'Board', 'description' => 'Board member', 'is_system_role' => true],
            ['name' => 'Viewer', 'description' => 'Read-only access', 'is_system_role' => true],
            ['name' => 'Contributor', 'description' => 'Can create and edit own content', 'is_system_role' => true],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->insert(array_merge($role, ['created_at' => now()]));
        }
    }
}