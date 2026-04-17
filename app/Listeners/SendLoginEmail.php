<?php

namespace App\Listeners;

use App\Events\UserLoggedIn;
use App\Mail\LoginNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendLoginEmail
{
    public function handle(UserLoggedIn $event): void
    {
        try {
            Mail::to($event->user->email)
                ->send(new LoginNotification($event->user));
        } catch (\Exception $e) {
            Log::error('SendLoginEmail falló: ' . $e->getMessage());
        }
    }
}
