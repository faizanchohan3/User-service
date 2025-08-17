<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Broadcast;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Yeh function tab chalega jab frontend 'orders.{userId}' channel ko sun'ne ki koshish karega
Broadcast::channel('orders.{userId}', function ($user, $userId) {
    // Yeh check karega ke login user ki ID aur channel ki ID same hain ya nahi.
    // Agar same hain, to ijazat mil jayegi.
    return (int) $user->id === (int) $userId;
});
