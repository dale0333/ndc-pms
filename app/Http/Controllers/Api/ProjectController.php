<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Requests\AddProjectMemberRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Models\ProjectStageHistory;
use App\Models\ProjectStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request)
    {
        $query = Project::with([
            'projectType', 'industry', 'sector', 'currentStage', 
            'status', 'projectOfficer', 'workgroupHead', 'creator'
        ]);

        // Filters
        if ($request->has('stage_id')) {
            $query->where('current_stage_id', $request->stage_id);
        }

        if ($request->has('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        if ($request->has('project_type_id')) {
            $query->where('project_type_id', $request->project_type_id);
        }

        if ($request->has('industry_id')) {
            $query->where('industry_id', $request->industry_id);
        }

        if ($request->has('is_svf')) {
            $query->where('is_svf', $request->boolean('is_svf'));
        }

        if ($request->has('is_archived')) {
            $query->where('is_archived', $request->boolean('is_archived'));
        } else {
            $query->active(); // Default: only active projects
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $projects = $query->paginate($perPage);

        return ProjectResource::collection($projects);
    }

    /**
     * Store a newly created project.
     */
    public function store(StoreProjectRequest $request)
    {
        DB::beginTransaction();
        try {
            // Generate project code
            $projectCode = $this->generateProjectCode($request->project_type_id);

            $project = Project::create(array_merge(
                $request->validated(),
                [
                    'project_code' => $projectCode,
                    'created_by' => auth()->id(),
                ]
            ));

            // Create stage history
            ProjectStageHistory::create([
                'project_id' => $project->id,
                'to_stage_id' => $project->current_stage_id,
                'changed_by' => auth()->id(),
                'change_reason' => 'Project created',
            ]);

            // Create status history
            ProjectStatusHistory::create([
                'project_id' => $project->id,
                'to_status_id' => $project->status_id,
                'changed_by' => auth()->id(),
                'change_reason' => 'Project created',
            ]);

            DB::commit();

            return new ProjectResource($project->load([
                'projectType', 'industry', 'sector', 'currentStage', 
                'status', 'projectOfficer', 'workgroupHead'
            ]));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error creating project', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        $project->load([
            'projectType', 'industry', 'sector', 'investmentType', 'fundingSource',
            'currentStage', 'status', 'projectOfficer', 'workgroupHead', 'creator',
            'members.user', 'members.role', 'tags', 'tasks', 'documents'
        ]);

        return new ProjectResource($project);
    }

    /**
     * Update the specified project.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        DB::beginTransaction();
        try {
            $oldStageId = $project->current_stage_id;
            $oldStatusId = $project->status_id;

            $project->update($request->validated());

            // Track stage change
            if ($request->has('current_stage_id') && $oldStageId != $request->current_stage_id) {
                ProjectStageHistory::create([
                    'project_id' => $project->id,
                    'from_stage_id' => $oldStageId,
                    'to_stage_id' => $request->current_stage_id,
                    'changed_by' => auth()->id(),
                    'change_reason' => $request->get('stage_change_reason'),
                ]);
            }

            // Track status change
            if ($request->has('status_id') && $oldStatusId != $request->status_id) {
                ProjectStatusHistory::create([
                    'project_id' => $project->id,
                    'from_status_id' => $oldStatusId,
                    'to_status_id' => $request->status_id,
                    'changed_by' => auth()->id(),
                    'change_reason' => $request->get('status_change_reason'),
                ]);
            }

            DB::commit();

            return new ProjectResource($project->fresh()->load([
                'projectType', 'industry', 'sector', 'currentStage', 'status'
            ]));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error updating project', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified project (soft delete).
     */
    public function destroy(Project $project)
    {
        $project->update(['is_deleted' => true]);
        $project->delete(); // Soft delete

        return response()->json(['message' => 'Project deleted successfully'], 200);
    }

    /**
     * Add a member to the project.
     */
    public function addMember(AddProjectMemberRequest $request, Project $project)
    {
        $member = $project->members()->create(array_merge(
            $request->validated(),
            ['assigned_by' => auth()->id()]
        ));

        return response()->json([
            'message' => 'Member added successfully',
            'member' => $member->load('user', 'role')
        ], 201);
    }

    /**
     * Remove a member from the project.
     */
    public function removeMember(Project $project, $memberId)
    {
        $member = $project->members()->findOrFail($memberId);
        $member->update(['removed_at' => now()]);

        return response()->json(['message' => 'Member removed successfully'], 200);
    }

    /**
     * Get project timeline (stage & status history).
     */
    public function timeline(Project $project)
    {
        $stageHistory = $project->stageHistory()
            ->with(['fromStage', 'toStage', 'changedBy'])
            ->orderBy('changed_at', 'desc')
            ->get();

        $statusHistory = $project->statusHistory()
            ->with(['fromStatus', 'toStatus', 'changedBy'])
            ->orderBy('changed_at', 'desc')
            ->get();

        return response()->json([
            'stage_history' => $stageHistory,
            'status_history' => $statusHistory,
        ]);
    }

    /**
     * Archive/unarchive project.
     */
    public function archive(Project $project)
    {
        $project->update(['is_archived' => !$project->is_archived]);

        return response()->json([
            'message' => $project->is_archived ? 'Project archived' : 'Project unarchived',
            'project' => new ProjectResource($project)
        ]);
    }

    /**
     * Generate unique project code.
     */
    private function generateProjectCode($projectTypeId = null)
    {
        $prefix = 'BDG'; // Default prefix
        $year = date('Y');
        
        // Get the last project number for this year
        $lastProject = Project::where('project_code', 'like', "{$prefix}-{$year}-%")
            ->orderBy('project_code', 'desc')
            ->first();

        if ($lastProject) {
            $lastNumber = (int) substr($lastProject->project_code, -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return "{$prefix}-{$year}-{$newNumber}";
    }
}