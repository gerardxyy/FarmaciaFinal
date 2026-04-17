<?php

namespace App\Providers;

use App\Events\UserLoggedIn;
use App\Listeners\SendLoginEmail;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Event::listen(
            UserLoggedIn::class,
            SendLoginEmail::class,
        );
    }
}
