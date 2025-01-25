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
    $request->validate([
        'q' => 'required|string|min:1|max:255',
    ]);

    $query = $request->input('q');
    $products = Product::where('name', 'like', '%' . $query . '%')->paginate(10);

    return view('frontend.search', [
        'products' => $products,
        'query' => $query,
    ]);
}



}
