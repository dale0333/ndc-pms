<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectApproval extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'workflow_id',
        'current_step_id',
        'overall_status',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function workflow()
    {
        return $this->belongsTo(ApprovalWorkflow::class, 'workflow_id');
    }

    public function currentStep()
    {
        return $this->belongsTo(ApprovalStep::class, 'current_step_id');
    }

    public function stepRecords()
    {
        return $this->hasMany(ApprovalStepRecord::class);
    }

    public function scopePending($query)
    {
        return $query->where('overall_status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('overall_status', 'approved');
    }
}