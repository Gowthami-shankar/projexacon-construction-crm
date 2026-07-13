<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    const ROLE_ADMIN = 'Admin';
    const ROLE_CLIENT = 'Client';
    const ROLE_PROJECT_MANAGER = 'Project Manager';
    const ROLE_SITE_MANAGER = 'Site Manager';
    const ROLE_ACCOUNTANT = 'Accountant';
    const ROLE_EMPLOYEE = 'Employee';
    const STATUS_ACTIVE = 'Active';
    const STATUS_INACTIVE = 'Inactive';

    public static function roles(): array
    {
        return [
            self::ROLE_ADMIN,
            self::ROLE_PROJECT_MANAGER,
            self::ROLE_SITE_MANAGER,
            self::ROLE_ACCOUNTANT,
            self::ROLE_EMPLOYEE,
            self::ROLE_CLIENT,
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_ACTIVE,
            self::STATUS_INACTIVE,
        ];
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'phone',
        'address',
        'company_name',
        'profile_photo_path',
        'email_notifications',
        'project_update_notifications',
        'billing_notifications',
        'dark_mode',
    ];

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_notifications' => 'boolean',
            'project_update_notifications' => 'boolean',
            'billing_notifications' => 'boolean',
            'dark_mode' => 'boolean',
        ];
    }

    public function client()
    {
        return $this->hasOne(Client::class);
    }

    public function projectAssignments()
    {
        return $this->hasMany(ProjectEmployee::class, 'employee_id');
    }

    public function assignedProjects()
    {
        return $this->belongsToMany(Project::class, 'project_employee', 'employee_id', 'project_id')
            ->withPivot('id', 'assignment_role', 'assignment_notes', 'assigned_date', 'status')
            ->withTimestamps();
    }
}
