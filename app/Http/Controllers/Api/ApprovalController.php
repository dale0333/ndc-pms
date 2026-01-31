<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveProjectRequest;
use App\Models\ProjectApproval;
use App\Models\ApprovalStepRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = ProjectApproval::with(['project', 'workflow', 'currentStep']);

        if ($request->has('status')) {
            $query->where('overall_status', $request->status);
        }

        $approvals = $query->paginate(15);

        return response()->json($approvals);
    }

    public function pending(Request $request)
    {
        // Get approvals pending for current user's role
        $user = Auth::user();
        $userRoleId = $user ? $user->default_role_id : null;

        $approvals = ProjectApproval::with(['project', 'workflow', 'currentStep'])
            ->whereHas('currentStep', function($query) use ($userRoleId) {
                $query->where('role_id', $userRoleId);
            })
            ->where('overall_status', 'pending')
            ->paginate(15);

        return response()->json($approvals);
    }

    public function approved(Request $request)
    {
        $query = ProjectApproval::with(['project', 'workflow', 'currentStep'])
            ->where('overall_status', 'approved');

        $approvals = $query->paginate(15);

        return response()->json($approvals);
    }

    public function rejected(Request $request)
    {
        $query = ProjectApproval::with(['project', 'workflow', 'currentStep'])
            ->where('overall_status', 'rejected');

        $approvals = $query->paginate(15);

        return response()->json($approvals);
    }

    public function approve(ApproveProjectRequest $request, ProjectApproval $approval)
    {
        $currentStep = $approval->currentStep;
        $userId = Auth::id(); // Get authenticated user ID
        
        // Record approval
        ApprovalStepRecord::updateOrCreate(
            [
                'project_approval_id' => $approval->id,
                'step_id' => $currentStep->id,
            ],
            [
                'approver_id' => $userId,
                'status' => $request->status,
                'comments' => $request->comments,
                'conditions' => $request->conditions,
                'reviewed_at' => now(),
            ]
        );

        // Move to next step or complete
        $nextStep = $approval->workflow->steps()
            ->where('step_order', '>', $currentStep->step_order)
            ->orderBy('step_order')
            ->first();

        if ($nextStep) {
            $approval->update(['current_step_id' => $nextStep->id]);
        } else {
            $approval->update([
                'overall_status' => $request->status,
                'completed_at' => now(),
            ]);
        }

        return response()->json([
            'message' => 'Approval recorded successfully',
            'approval' => $approval->fresh(),
        ]);
    }

    public function reject(Request $request, ProjectApproval $approval)
    {
        $request->validate([
            'comments' => 'required|string',
        ]);

        $userId = Auth::id(); // Get authenticated user ID

        ApprovalStepRecord::updateOrCreate(
            [
                'project_approval_id' => $approval->id,
                'step_id' => $approval->current_step_id,
            ],
            [
                'approver_id' => $userId,
                'status' => 'rejected',
                'comments' => $request->comments,
                'reviewed_at' => now(),
            ]
        );

        $approval->update([
            'overall_status' => 'rejected',
            'completed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Project rejected',
            'approval' => $approval,
        ]);
    }

    public function returnForRevision(Request $request, ProjectApproval $approval)
    {
        $request->validate([
            'comments' => 'required|string',
        ]);

        $userId = Auth::id(); // Get authenticated user ID

        ApprovalStepRecord::updateOrCreate(
            [
                'project_approval_id' => $approval->id,
                'step_id' => $approval->current_step_id,
            ],
            [
                'approver_id' => $userId,
                'status' => 'returned',
                'comments' => $request->comments,
                'reviewed_at' => now(),
            ]
        );

        $approval->update([
            'overall_status' => 'returned',
            'current_step_id' => null, // Reset to first step
        ]);

        return response()->json([
            'message' => 'Project returned for revision',
            'approval' => $approval,
        ]);
    }

    public function approvalHistory(ProjectApproval $approval)
    {
        $history = ApprovalStepRecord::with(['step', 'approver'])
            ->where('project_approval_id', $approval->id)
            ->orderBy('reviewed_at', 'desc')
            ->get();

        return response()->json($history);
    }
}