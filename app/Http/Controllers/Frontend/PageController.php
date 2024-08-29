<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends BaseController
{
    public function home()
    {
        return view('frontend.home');
    }

    public function search(Request $request)
    {
        $product = Product::where('name', 'like', '%' . $request->q . '%')->get();
        return $product;
    }


}
