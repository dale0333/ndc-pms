<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Project permissions
            ['name' => 'view_project', 'resource' => 'project', 'action' => 'read', 'description' => 'View project details'],
            ['name' => 'create_project', 'resource' => 'project', 'action' => 'create', 'description' => 'Create new project'],
            ['name' => 'edit_project', 'resource' => 'project', 'action' => 'update', 'description' => 'Edit project details'],
            ['name' => 'delete_project', 'resource' => 'project', 'action' => 'delete', 'description' => 'Delete project'],
            ['name' => 'approve_project', 'resource' => 'project', 'action' => 'approve', 'description' => 'Approve project'],
            ['name' => 'archive_project', 'resource' => 'project', 'action' => 'archive', 'description' => 'Archive project'],
            
            // Task permissions
            ['name' => 'view_task', 'resource' => 'task', 'action' => 'read', 'description' => 'View tasks'],
            ['name' => 'create_task', 'resource' => 'task', 'action' => 'create', 'description' => 'Create new task'],
            ['name' => 'edit_task', 'resource' => 'task', 'action' => 'update', 'description' => 'Edit task'],
            ['name' => 'delete_task', 'resource' => 'task', 'action' => 'delete', 'description' => 'Delete task'],
            ['name' => 'assign_task', 'resource' => 'task', 'action' => 'assign', 'description' => 'Assign task to users'],
            
            // Document permissions
            ['name' => 'view_document', 'resource' => 'document', 'action' => 'read', 'description' => 'View documents'],
            ['name' => 'upload_document', 'resource' => 'document', 'action' => 'create', 'description' => 'Upload documents'],
            ['name' => 'edit_document', 'resource' => 'document', 'action' => 'update', 'description' => 'Edit document details'],
            ['name' => 'delete_document', 'resource' => 'document', 'action' => 'delete', 'description' => 'Delete documents'],
            ['name' => 'approve_document', 'resource' => 'document', 'action' => 'approve', 'description' => 'Approve documents'],
            
            // User permissions
            ['name' => 'view_user', 'resource' => 'user', 'action' => 'read', 'description' => 'View users'],
            ['name' => 'create_user', 'resource' => 'user', 'action' => 'create', 'description' => 'Create new user'],
            ['name' => 'edit_user', 'resource' => 'user', 'action' => 'update', 'description' => 'Edit user details'],
            ['name' => 'delete_user', 'resource' => 'user', 'action' => 'delete', 'description' => 'Delete user'],
            
            // Report permissions
            ['name' => 'view_reports', 'resource' => 'report', 'action' => 'read', 'description' => 'View reports'],
            ['name' => 'create_report', 'resource' => 'report', 'action' => 'create', 'description' => 'Create custom reports'],
            ['name' => 'export_report', 'resource' => 'report', 'action' => 'export', 'description' => 'Export reports'],
            
            // Settings permissions
            ['name' => 'manage_settings', 'resource' => 'settings', 'action' => 'manage', 'description' => 'Manage system settings'],
            ['name' => 'manage_roles', 'resource' => 'role', 'action' => 'manage', 'description' => 'Manage roles and permissions'],
            
            // Project member permissions
            ['name' => 'manage_members', 'resource' => 'project_member', 'action' => 'manage', 'description' => 'Manage project members'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->insert(array_merge($permission, ['created_at' => now()]));
        }
    }
}