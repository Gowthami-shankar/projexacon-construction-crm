<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $table = 'progress_updates';

    protected $fillable = [
        'project_id',
        'engineer_id',
        'progress',
        'remarks',
        'progress_date',
    ];

    protected $casts = [
        'progress_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function photos()
    {
        return $this->hasMany(ProgressUpdatePhoto::class, 'progress_id');
    }
}
