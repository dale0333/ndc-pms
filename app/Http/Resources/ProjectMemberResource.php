<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectMemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'role' => new RoleResource($this->whenLoaded('role')),
            'assignment_type' => $this->assignment_type,
            'permissions' => [
                'can_view' => $this->can_view,
                'can_edit' => $this->can_edit,
                'can_delete' => $this->can_delete,
                'can_approve' => $this->can_approve,
                'can_manage_members' => $this->can_manage_members,
            ],
            'assigned_by' => new UserResource($this->whenLoaded('assignedBy')),
            'assigned_at' => $this->assigned_at->toDateTimeString(),
        ];
    }
}