<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $carts = [];
        $addresses = ShippingAddress::where('user_id', Auth::user()->id)->get();
        foreach ($request->carts as $c) {
            $cart = Cart::find($c);
            $carts[] = $cart;
        }
        return view('frontend.order', compact('carts', 'addresses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request->all();
        $request->validate([
            'shipping_address_id' => 'required',
        ]);

        foreach ($request->orders as $o) {
            $p = Cart::find($o);
            $order = new Order();

            $sp = $p->product->selling_price;
            $dis_per = $p->product->discount_percent;
            $dis_amt = $sp * $dis_per / 100;
            $single_amt = $sp - $dis_amt;
            $amt = $single_amt * $p->qty;


            $order->name = $p->product->name;
            $order->qty = $p->qty;
            $order->product_id = $p->product->id;
            $order->amt = $amt;
            $order->shipping_address_id = $request->shipping_address_id;
            $order->payment_type = "Cod";

            $order->save();
            $p->delete();
        }

        toast('Order placed successfully', 'success');
        return redirect()->route('cart.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
