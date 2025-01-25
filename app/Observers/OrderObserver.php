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

        $orderNames = '';

        if (is_iterable($order)) {
            if ($order instanceof \Illuminate\Support\Collection) {
                $orderNames = $order->pluck('name')->join(', ');
            } else {
                $orderNames = implode(', ', array_map(function ($item) {
                    return is_object($item) ? $item->name : $item['name'];
                }, $order));
            }
        } elseif (is_object($order)) {
            $orderNames = $order->name;
        } elseif (is_array($order)) {
            $orderNames = $order['name'];
        }

        $data = [
            'name' => Auth::user()->name,
            'subject' => 'Order Placed',
            'body' => 'Your request for order ' . $orderNames . ' has been placed successfully.'

        ];

        $data2 = [
            'name' => $order->product->store->name,
            'subject' => 'Order Received',
            'body' => 'You have a request for
            order ' . $orderNames . ' and have to deliver it
            to ' . $order->shipping_address->title . ' ' . $order->shipping_address->province . ' '
                . $order->shipping_address->city . ' ' . $order->shipping_address->ward . ' ' .
                $order->shipping_address->address_note . ' to user ' .
                $order->shipping_address->user->name . '.',
        ];

        Mail::to($order->shipping_address->user->email)->send(new OrderMail($data));
        Mail::to($order->product->store->email)->send(new OrderMail($data2));
    }
}
