<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Get role IDs
        $roles = DB::table('roles')->pluck('id', 'name');
        $permissions = DB::table('permissions')->pluck('id', 'name');

        // Administrator - all permissions
        $adminPerms = $permissions->values()->toArray();
        foreach ($adminPerms as $permId) {
            DB::table('role_permissions')->insert([
                'role_id' => $roles['Administrator'],
                'permission_id' => $permId,
                'created_at' => now(),
            ]);
        }

        // Project Officer permissions
        $projectOfficerPerms = [
            'view_project', 'create_project', 'edit_project',
            'view_task', 'create_task', 'edit_task', 'assign_task',
            'view_document', 'upload_document', 'edit_document',
            'view_reports', 'create_report', 'export_report',
        ];
        foreach ($projectOfficerPerms as $perm) {
            DB::table('role_permissions')->insert([
                'role_id' => $roles['Project Officer'],
                'permission_id' => $permissions[$perm],
                'created_at' => now(),
            ]);
        }

        // Workgroup Head permissions
        $workgroupPerms = array_merge($projectOfficerPerms, [
            'approve_project', 'delete_task', 'approve_document', 'manage_members'
        ]);
        foreach ($workgroupPerms as $perm) {
            DB::table('role_permissions')->insert([
                'role_id' => $roles['Workgroup Head'],
                'permission_id' => $permissions[$perm],
                'created_at' => now(),
            ]);
        }

        // Viewer permissions
        $viewerPerms = ['view_project', 'view_task', 'view_document', 'view_reports'];
        foreach ($viewerPerms as $perm) {
            DB::table('role_permissions')->insert([
                'role_id' => $roles['Viewer'],
                'permission_id' => $permissions[$perm],
                'created_at' => now(),
            ]);
        }
    }
}