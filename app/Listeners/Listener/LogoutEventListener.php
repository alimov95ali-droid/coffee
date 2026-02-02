<?php

namespace App\Listeners\Listener;
use App\Events\Event\LoginEvent;
 use App\Events\Event\LogoutEvent; 
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogoutEventListener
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
    public function handle(LogoutEvent $user): void
    {
        Log::info($user->user->name)." foydalanuvchi chiqan vaqti".date("d.m.Y  h:i:s");
    }
}
