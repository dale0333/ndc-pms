<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        // Create default approval workflow
        $workflowId = DB::table('approval_workflows')->insertGetId([
            'name' => 'Standard Project Approval',
            'description' => 'Standard approval workflow for all projects',
            'project_type_id' => null, // applies to all types
            'is_active' => true,
            'created_at' => now(),
        ]);

        // Get role IDs
        $roles = DB::table('roles')->pluck('id', 'name');

        // Create approval steps
        $steps = [
            ['workflow_id' => $workflowId, 'step_order' => 1, 'role_id' => $roles['Project Officer'], 'step_name' => 'Initial Review', 'is_required' => true, 'can_skip' => false],
            ['workflow_id' => $workflowId, 'step_order' => 2, 'role_id' => $roles['Workgroup Head'], 'step_name' => 'Workgroup Approval', 'is_required' => true, 'can_skip' => false],
            ['workflow_id' => $workflowId, 'step_order' => 3, 'role_id' => $roles['ManCom'], 'step_name' => 'ManCom Approval', 'is_required' => true, 'can_skip' => false],
            ['workflow_id' => $workflowId, 'step_order' => 4, 'role_id' => $roles['Board'], 'step_name' => 'Board Approval', 'is_required' => true, 'can_skip' => false],
        ];

        foreach ($steps as $step) {
            DB::table('approval_steps')->insert(array_merge($step, ['created_at' => now()]));
        }
    }
}