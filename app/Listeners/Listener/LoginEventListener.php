<?php

namespace App\Listeners\Listener;
use Illuminate\Support\Facades\Log;
use App\Events\Event\LoginEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LoginEventListener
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
    public function handle(LoginEvent $event): void
    {
     Log::info($event->user->name)." foydalanuvchi kirgan vaqti".date("d.m.Y  h:i:s");
    }
}
