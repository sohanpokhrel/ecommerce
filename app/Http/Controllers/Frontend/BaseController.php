<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Product;
use App\Models\Stores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class BaseController extends Controller
{
    public function __construct()
    {
        $company = Company::first();
        $stores = Stores::all();
        $products = Product::all();

        View::share([
            'company' => $company,
            'stores' => $stores,
            'products' => $products
        ]);
    }
}
