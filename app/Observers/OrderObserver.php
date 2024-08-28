<?php

namespace App\Observers;

use App\Mail\OrderMail;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     *
     * @param  \App\Models\Order  $order
     * @return void
     */
    public function created(Order $order)
    {
        $data = [
            'name' => Auth::user()->name,
            'subject' => 'Order Placed',
            'body' => 'Your request for order' . $order . 'has been placed successfully.'

        ];

        Mail::to($order->user->email)->send(new OrderMail($data));
    }
}
