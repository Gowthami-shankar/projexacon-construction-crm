<?php

namespace App\Events;

use App\Models\Handover;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HandoverReady
{
    use Dispatchable, SerializesModels;

    public Handover $handover;

    /**
     * Create a new event instance.
     */
    public function __construct(Handover $handover)
    {
        $this->handover = $handover;
    }
}
