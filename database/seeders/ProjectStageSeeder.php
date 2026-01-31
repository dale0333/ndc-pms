<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectStageSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            ['name' => 'Proposal', 'sequence_order' => 1, 'description' => 'Project proposal stage', 'is_active' => true],
            ['name' => 'Evaluation', 'sequence_order' => 2, 'description' => 'Project evaluation stage', 'is_active' => true],
            ['name' => 'Approval', 'sequence_order' => 3, 'description' => 'Project approval stage', 'is_active' => true],
            ['name' => 'Implementation', 'sequence_order' => 4, 'description' => 'Project implementation stage', 'is_active' => true],
            ['name' => 'Construction Operation', 'sequence_order' => 5, 'description' => 'Construction and operation stage', 'is_active' => true],
            ['name' => 'Completion', 'sequence_order' => 6, 'description' => 'Project completion stage', 'is_active' => true],
            ['name' => 'Divestment', 'sequence_order' => 7, 'description' => 'Project divestment stage', 'is_active' => true],
        ];

        foreach ($stages as $stage) {
            DB::table('project_stages')->insert(array_merge($stage, ['created_at' => now()]));
        }
    }
}