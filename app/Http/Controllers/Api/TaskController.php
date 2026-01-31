<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(Request $request)
    {
        $query = Task::with(['project', 'assignedTo', 'assignedBy']);

        // Filters
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->has('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->has('is_milestone')) {
            $query->where('is_milestone', $request->boolean('is_milestone'));
        }

        if ($request->has('overdue')) {
            $query->overdue();
        }

        $query->active(); // Only active tasks

        // Sorting
        $sortBy = $request->get('sort_by', 'due_date');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $tasks = $query->paginate($perPage);

        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create(array_merge(
            $request->validated(),
            ['assigned_by' => auth()->id()]
        ));

        // TODO: Send notification to assigned user

        return new TaskResource($task->load(['project', 'assignedTo', 'assignedBy']));
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        $task->load([
            'project', 'assignedTo', 'assignedBy', 
            'parentTask', 'subtasks', 'dependencies', 'resources'
        ]);

        return new TaskResource($task);
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return new TaskResource($task->fresh()->load(['project', 'assignedTo']));
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        $task->update(['is_deleted' => true]);

        return response()->json(['message' => 'Task deleted successfully'], 200);
    }

    /**
     * Update task progress.
     */
    public function updateProgress(Request $request, Task $task)
    {
        $request->validate([
            'progress_percentage' => 'required|integer|min:0|max:100',
        ]);

        $task->update(['progress_percentage' => $request->progress_percentage]);

        // Auto-complete if 100%
        if ($request->progress_percentage == 100 && $task->status != 'completed') {
            $task->update([
                'status' => 'completed',
                'completion_date' => now(),
            ]);
        }

        return new TaskResource($task);
    }
}