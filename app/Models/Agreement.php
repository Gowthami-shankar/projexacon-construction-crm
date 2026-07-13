<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agreement extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'project_id', 'title', 'description', 'agreement_type', 'agreement_date',
        'contract_value', 'start_date', 'end_date', 'document', 'file_path', 'status',
        'is_signed', 'signed_date', 'signed_by',
    ];

    protected $casts = [
        'agreement_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_date' => 'date',
        'is_signed' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function isExpired(): bool
    {
        return $this->end_date && $this->end_date->isPast();
    }

    public function resolvedStatus(): string
    {
        if ($this->is_signed) {
            return 'Signed';
        }

        if ($this->isExpired()) {
            return 'Expired';
        }

        $status = trim((string) $this->status);

        return $status !== '' ? $status : 'Pending';
    }

    public function statusBadgeClass(): string
    {
        return match ($this->resolvedStatus()) {
            'Signed' => 'success',
            'Expired' => 'danger',
            default => 'warning',
        };
    }

    public function statusIcon(): string
    {
        return match ($this->resolvedStatus()) {
            'Signed' => 'fa-check-circle',
            'Expired' => 'fa-times-circle',
            default => 'fa-clock',
        };
    }

    public function storagePath(): ?string
    {
        return $this->file_path ?: $this->document;
    }

    public function displayTitle(): string
    {
        return $this->title ?: $this->agreement_type ?: 'Agreement';
    }

    public static function computeStats($agreements): array
    {
        $collection = collect($agreements);

        return [
            'total' => $collection->count(),
            'signed' => $collection->filter(fn (self $agreement) => $agreement->is_signed)->count(),
            'pending' => $collection->filter(fn (self $agreement) => $agreement->resolvedStatus() === 'Pending')->count(),
            'expired' => $collection->filter(fn (self $agreement) => $agreement->resolvedStatus() === 'Expired')->count(),
        ];
    }
}
