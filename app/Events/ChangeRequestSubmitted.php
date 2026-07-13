<?php

namespace App\Events;

use App\Models\ChangeRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChangeRequestSubmitted
{
    use Dispatchable, SerializesModels;

    public ChangeRequest $changeRequest;

    /**
     * Create a new event instance.
     */
    public function __construct(ChangeRequest $changeRequest)
    {
        $this->changeRequest = $changeRequest;
    }
}
