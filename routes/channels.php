<?php
use App\Models\Order;
use App\Models\User;

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('orders.{order}', function (
    User $user,
    Order $order
) {
    return $order->user_id === $user->id;
});