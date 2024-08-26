<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends BaseController
{
    public function home()
    {
        return view('frontend.home');
    }

    public function order()
    {
        $carts = Cart::where('user_id', Auth::user()->id)->get();
        return view('frontend.order', compact('carts'));
    }
}
