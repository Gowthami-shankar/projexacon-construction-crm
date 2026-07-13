<?php

namespace App\Events;

use App\Models\Project;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProjectProgressChanged
{
    use Dispatchable, SerializesModels;

    public Project $project;
    public int $previousProgress;
    public int $currentProgress;
    public ?string $remarks;

    /**
     * Create a new event instance.
     */
    public function __construct(Project $project, int $previousProgress, int $currentProgress, ?string $remarks = null)
    {
        $this->project = $project;
        $this->previousProgress = $previousProgress;
        $this->currentProgress = $currentProgress;
        $this->remarks = $remarks;
    }
}
