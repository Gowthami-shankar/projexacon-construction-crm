<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'company_name',
        'email',
        'phone',
        'address',
        'portal_access_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function meetings()
    {
        return $this->hasMany(Meeting::class);
    }

    public function agreements()
    {
        return $this->hasMany(Agreement::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function handovers()
    {
        return $this->hasMany(Handover::class);
    }

    public function changeRequests()
    {
        return $this->hasMany(ChangeRequest::class);
    }
}
