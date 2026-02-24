<?php

namespace App\Listeners;

use App\Events\TicketCreated;
use function App\Helpers\enrichTicketWithOpenAI;
//use Illuminate\Contracts\Queue\ShouldQueue; - make async later
//use Illuminate\Queue\InteractsWithQueue;

class EnrichTicket // implements ShouldQueue - make async later
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TicketCreated $event): void
    {
        $extraData = enrichTicketWithOpenAI($event->ticket->title, $event->ticket->description);
        $event->ticket->update($extraData);
    }
}
