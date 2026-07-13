<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_name', 'client_id', 'start_date', 'end_date',
        'phase', 'milestone', 'progress', 'status', 'budget', 'description',
        'last_client_update_at', 'document_path',
        'created_by', 'assigned_project_manager_id', 'site_manager_id',
    ];

    protected $casts = [
        'start_date'            => 'date',
        'end_date'              => 'date',
        'last_client_update_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            if (empty($project->status)) {
                $project->status = 'Planning';
            }
        });
    }

    // ─── Visibility Scope ────────────────────────────────────────────────────────

    /**
     * Scope projects to only those visible to the given user, based on their role.
     *
     * - Admin / Accountant : all projects (no filter)
     * - Project Manager    : projects they own (created_by or assigned_project_manager_id)
     * - Site Manager       : projects assigned to them (site_manager_id)
     * - Employee           : projects where they have an active assignment in project_employee
     * - Client             : projects linked to their client record (by email)
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return match ($user->role) {
            User::ROLE_ADMIN,
            User::ROLE_ACCOUNTANT => $query, // unrestricted

            User::ROLE_PROJECT_MANAGER => $query->where(function (Builder $q) use ($user) {
                $q->where('assigned_project_manager_id', $user->id)
                  ->orWhere('created_by', $user->id)
                  ->orWhereHas('assignedEmployees', function (Builder $employeeQuery) use ($user) {
                      $employeeQuery->where('employee_id', $user->id)
                          ->where('project_employee.status', 'Active');
                  });
            }),

            User::ROLE_SITE_MANAGER => $query->where(function (Builder $q) use ($user) {
                $q->where('site_manager_id', $user->id)
                  ->orWhereHas('assignedEmployees', function (Builder $employeeQuery) use ($user) {
                      $employeeQuery->where('employee_id', $user->id)
                          ->where('project_employee.status', 'Active');
                  });
            }),

            User::ROLE_EMPLOYEE => $query->whereHas('assignedEmployees', function (Builder $q) use ($user) {
                $q->where('employee_id', $user->id)
                  ->where('project_employee.status', 'Active');
            }),

            User::ROLE_CLIENT => (function () use ($query, $user) {
                $client = \App\Models\Client::where('email', $user->email)->first();
                return $client
                    ? $query->where('client_id', $client->id)
                    : $query->whereRaw('1 = 0');
            })(),

            default => $query->whereRaw('1 = 0'),
        };
    }

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedManager()
    {
        return $this->belongsTo(User::class, 'assigned_project_manager_id');
    }

    public function assignedSiteManager()
    {
        return $this->belongsTo(User::class, 'site_manager_id');
    }

    public function siteUpdates()
    {
        return $this->hasMany(SiteUpdate::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function handover()
    {
        return $this->hasOne(Handover::class);
    }

    public function meetings()
    {
        return $this->hasMany(Meeting::class);
    }

    public function agreements()
    {
        return $this->hasMany(Agreement::class);
    }

    public function documents()
    {
        return $this->hasMany(ProjectDocument::class);
    }

    public function materials()
    {
        return $this->hasMany(MaterialUsage::class, 'project_id');
    }

    public function materialUsages()
    {
        return $this->hasMany(MaterialUsage::class, 'project_id');
    }

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }

    public function progressUpdates()
    {
        return $this->hasMany(Progress::class, 'project_id');
    }

    public function changeRequests()
    {
        return $this->hasMany(ChangeRequest::class);
    }

    public function costs()
    {
        return $this->hasMany(ProjectCost::class);
    }

    public function assignments()
    {
        return $this->hasMany(ProjectEmployee::class, 'project_id');
    }

    public function assignedEmployees()
    {
        return $this->belongsToMany(User::class, 'project_employee', 'project_id', 'employee_id')
            ->withPivot('id', 'assignment_role', 'assignment_notes', 'assigned_date', 'status')
            ->withTimestamps();
    }
}
