<?php

namespace App\Events;

use App\Models\ProjectEmployee;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmployeeAssigned
{
    use Dispatchable, SerializesModels;

    public ProjectEmployee $assignment;

    /**
     * Create a new event instance.
     */
    public function __construct(ProjectEmployee $assignment)
    {
        $this->assignment = $assignment;
    }
}
