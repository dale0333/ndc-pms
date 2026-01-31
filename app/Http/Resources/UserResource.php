<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'role' => new RoleResource($this->whenLoaded('defaultRole')),
            'is_active' => $this->is_active,
            'last_login' => $this->last_login?->toDateTimeString(),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}