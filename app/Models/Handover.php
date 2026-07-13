<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Handover extends Model
{
    use HasFactory;

    public const APPROVAL_PENDING = 'Pending Approval';
    public const APPROVAL_APPROVED = 'Approved';

    protected $fillable = [
        'project_id', 'client_id', 'certificate', 'warranty_period', 'handover_date',
        'checklist_status', 'certificate_issued', 'completion_summary',
        'final_document_path', 'checklist_items', 'client_approval_status',
        'approved_by', 'approval_date', 'client_remarks', 'signature_path',
    ];

    protected $casts = [
        'handover_date' => 'date',
        'approval_date' => 'datetime',
        'certificate_issued' => 'boolean',
    ];

    public function isApproved(): bool
    {
        return $this->client_approval_status === self::APPROVAL_APPROVED;
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
