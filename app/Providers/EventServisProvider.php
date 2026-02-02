<?php

namespace App\Providers;
use App\Listeners\Listener\LoginEventListener;
use App\Listeners\Listener\LogoutEventListener;
use App\Events\Event\LoginEvent;
use App\Events\Event\LogoutEvent;
use Illuminate\Support\ServiceProvider;

class EventServisProvider extends ServiceProvider
{
    protected $listen=[
        LoginEvent::class=>[
            LoginEventListener::class,
        ],
        LogoutEvent::class=>[
            LogoutEventListener::class,
        ],
    ];
    
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
