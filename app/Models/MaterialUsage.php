<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialUsage extends Model
{
    use HasFactory;

    protected $table = 'material_usages';

    protected $fillable = [
        'project_id',
        'user_id',
        'material_name',
        'quantity',
        'usage_date',
        'used_by',
    ];

    protected $casts = [
        'usage_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
