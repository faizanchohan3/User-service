<?php

use Illuminate\Support\Facades\Broadcast;

// Yeh rule batata hai ke kon private channel ko sun sakta hai
Broadcast::channel('orders.{userId}', function ($user, $userId) {
    // Sirf wohi user sun sakta hai jiski ID channel ki ID se match karti ho
    return (int) $user->id === (int) $userId;
});
