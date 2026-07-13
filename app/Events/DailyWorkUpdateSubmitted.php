<?php

namespace App\Events;

use App\Models\SiteUpdate;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DailyWorkUpdateSubmitted
{
    use Dispatchable, SerializesModels;

    public SiteUpdate $siteUpdate;

    /**
     * Create a new event instance.
     */
    public function __construct(SiteUpdate $siteUpdate)
    {
        $this->siteUpdate = $siteUpdate;
    }
}
