<?php

namespace App\Events;

use App\Models\ChangeRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChangeRequestStatusChanged
{
    use Dispatchable, SerializesModels;

    public ChangeRequest $changeRequest;
    public string $status;

    /**
     * Create a new event instance.
     */
    public function __construct(ChangeRequest $changeRequest, string $status)
    {
        $this->changeRequest = $changeRequest;
        $this->status = $status;
    }
}
