<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'client_id', 'invoice_number', 'subtotal', 'gst_percentage',
        'gst_amount', 'final_total_amount', 'amount', 'payment_status',
        'invoice_date', 'due_date', 'file_path',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'gst_percentage' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'final_total_amount' => 'decimal:2',
        'amount' => 'decimal:2',
        'invoice_date' => 'date',
        'due_date' => 'date',
    ];

    public function getDisplaySubtotalAttribute(): float
    {
        return (float) ($this->subtotal ?? $this->amount ?? 0);
    }

    public function getDisplayGstPercentageAttribute(): float
    {
        return (float) ($this->gst_percentage ?? 0);
    }

    public function getDisplayGstAmountAttribute(): float
    {
        return (float) ($this->gst_amount ?? 0);
    }

    public function getDisplayFinalTotalAttribute(): float
    {
        return (float) ($this->final_total_amount ?? $this->amount ?? 0);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
