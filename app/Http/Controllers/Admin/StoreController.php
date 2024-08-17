<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $stores = Stores::all();
            return view('admin.store.index', compact('stores'));
        } else {
            $store = Stores::where('admin_id', Auth::user()->id)->first();
            return view('admin.store.vendor.index', compact('store'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        if (Auth::user()->role == 'admin') {
            $stores = Stores::find($id);
            return view('admin.store.edit', compact('stores'));
        } else {
            $store = Stores::where('admin_id', Auth::user()->id)->first();
            return view('admin.store.vendor.edit', compact('store'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required'
        ]);

        $store = Stores::find($id);
        $store->name = $request->name;
        $store->email = $request->email;
        $store->phone = $request->phone;
        $store->address = $request->address;
        $store->status = $request->status;

        if ($request->hasFile('image')) {
            $image = $request->image;
            $logoName = time() . "." . $image->getClientOriginalExtension();
            $image->move('images', $logoName);
            $store->image = 'images/' . $logoName;
        }
        $store->update();

        toast("Changes Saved Successufully!", 'success');

        return redirect()->route('admin.stores.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $store = Stores::find($id);
        $store->delete();
        return redirect()->route('admin.store.index');
    }
}
