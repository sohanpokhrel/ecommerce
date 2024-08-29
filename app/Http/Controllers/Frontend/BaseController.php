<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Company;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingAddress;
use App\Models\Stores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class BaseController extends Controller
{
    public function __construct()
    {
        $company = Company::first();
        $stores = Stores::all();
        $products = Product::limit(20)->get();
        $addresses = ShippingAddress::get();
        $orders = Order::get();

        $carts = [];
        if (Auth::check()) {
            $carts = Cart::where('user_id', Auth::user()->id)->get();
        }

        View::share([
            'company' => $company,
            'stores' => $stores,
            'products' => $products,
            'carts' => $carts,
            'addresses' => $addresses,
            'order' => $orders
        ]);
    }
}
