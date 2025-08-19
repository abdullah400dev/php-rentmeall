<?php

namespace App\Listeners;

use App\Events\ItemEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ItemListener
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
     * @param  \App\Events\ItemEvent  $event
     * @return void
     */
    public function handle(ItemEvent $event)
    {
              //  dd($event->message);
    }
}
