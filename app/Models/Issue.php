<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'engineer_id', 'issue_title', 'issue_description', 'reported_by', 'status', 'issue_date'
    ];

    protected $casts = [
        'issue_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function engineerUser()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }
}
