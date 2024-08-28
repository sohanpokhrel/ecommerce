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
        return $request->all();
        $request->validate([
            'name' => 'required',
            'qty' => 'required',
            'product_id' => 'required',
            'amt' => 'required',
            'payment_type' => 'required',
            'Shipping_address_id' => 'required',
        ]);

        $order = new Order();
        $order->name = $carts->product->name;
        $order->qty = $request->qty;
        $order->product_id = $request->product_id;
        $order->amt = $request->amt;
        $order->payment_type = $request->payment_type;
        $order->Shipping_address_id = $request->Shipping_address_id;
        $order->user_id = Auth::user()->id;
        $order->save();
        toast('Order placed successfully', 'success');
        return redirect()->back();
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
