<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Stores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::where('store_id', Auth::guard('admin')->user()->stores[0]->id)->get();
        return view('admin.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
            'selling_price' => 'required|numeric',
            'description' => 'required|min:20',
            'discount_percent' => 'nullable|numeric|max:100',

        ]);

        $store = Stores::where('admin_id', Auth::guard('admin')->user()->id)->first();

        $product = new Product();
        $product->name = $request->name;
        $product->selling_price = $request->selling_price;
        $product->discount_percent = $request->discount_percent;
        $product->description = $request->description;
        $product->store_id = $store->id;

        if ($request->hasFile('image')) {
            $image = $request->image;
            $imageName = time() . "." . $image->getClientOriginalExtension();
            $image->move('images', $imageName);
            $product->image = 'images/' . $imageName;
        }

        $product->save();
        toast('product created successfully', 'success');
        return redirect()->route('admin.product.index');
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
        $product = Product::find($id);
        return view('admin.product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'selling_price' => 'required|numeric',
            'discount_percent' => 'nullable|numeric',
            'description' => 'required|min:20',

        ]);

        $product = Product::find($id);
        $product->name = $request->name;
        $product->selling_price = $request->selling_price;
        $product->description = $request->description;
        $product->discount_percent = $request->discount_percent;

        if ($request->hasFile('image')) {
            $image = $request->image;
            $imageName = time() . "." . $image->getClientOriginalExtension();
            $image->move('images', $imageName);
            $product->image = 'images/' . $imageName;
        }

        $product->update();
        toast('product updated successfully', 'success');
        return redirect()->route('admin.product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $product = Product::find($id);
        $product->delete();
        toast('product deleted successfully', 'success');
        return redirect()->route('admin.product.index');
    }
}
