<?php

namespace Modules\Quotation\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Quotation\Models\Quotation;

class EmailQuotationEvent
{
    use SerializesModels;

    public $quotation;

    /**
     * Create a new event instance.
     *
     * @param Quotation $quotation
     */
    public function __construct(Quotation $quotation)
    {
        $this->quotation = $quotation;
    }

    /**
     * Get the channels the event should be broadcast on.
     *
     * @return array
     */
    public function broadcastOn()
    {
        return [];
    }
}
