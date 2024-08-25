<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('frontend.carts.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'price' => 'required',
            'qty' => 'required',
        ]);

        $cart = new Cart();
        $cart->product_id = $request->product_id;
        $cart->qty = $request->qty;
        $cart->user_id = Auth::user()->id;
        $cart->amt = $request->qty * $request->price;
        $cart->save();
        toast('Product added to cart successfully', 'success');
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
        $cart = Cart::find($id);
        return view('frontend.carts.edit', compact('cart'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_id' => 'required',
            'price' => 'required',
            'qty' => 'required',
        ]);

        $cart = Cart::find($id);
        $cart->product_id = $request->product_id;
        $cart->qty = $request->qty;
        $cart->user_id = Auth::user()->id;
        $cart->amt = $request->qty * $request->price;
        $cart->update();
        toast('Product added to cart successfully', 'success');
        return redirect()->back();

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
