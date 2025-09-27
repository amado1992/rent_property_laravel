<?php

namespace Modules\Quotation\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Modules\Quotation\Notifications\EmailQuotationNotification;

class EmailQuotationListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param object $event
     * @return void
     */
    public function handle($event)
    {
        $name = $event->quotation->customer->reason_social;
        $email = $event->quotation->customer->email;

        if ($event->quotation->customerContact) {
            $name = $event->quotation->customerContact->name;
            $email = $event->quotation->customerContact->email;
        }

        Notification::route('mail', [$email => $name])
            ->notify(new EmailQuotationNotification($event->quotation));
    }
}
