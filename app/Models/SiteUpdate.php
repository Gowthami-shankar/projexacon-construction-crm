<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'engineer_id', 'update_date', 'work_done', 'engineer', 'status', 'approval_status', 'remarks'
    ];

    protected $casts = [
        'update_date' => 'date',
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
