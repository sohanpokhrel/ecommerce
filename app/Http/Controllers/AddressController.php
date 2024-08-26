<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Frontend\BaseController;
use App\Models\ShippingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $address = ShippingAddress::where('user_id', Auth::user()->id)->get();
        return view('frontend.address.index', compact('address'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('frontend.address.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'province' => 'required',
            'city' => 'required',
            'ward' => 'required',
        ]);

        $address = new ShippingAddress();
        $address->title = $request->title;
        $address->province = $request->province;
        $address->city = $request->city;
        $address->ward = $request->ward;
        $address->address_note = $request->address_note;
        $address->user_id = Auth::user()->id;
        $address->save();
        toast('Address created successfully', 'success');
        return redirect()->route('address.index');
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
        $address = ShippingAddress::find($id);
        return view('frontend.address.edit', compact('address'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'title' => 'required',
            'province' => 'required',
            'city' => 'required',
            'ward' => 'required',
        ]);

        $address = ShippingAddress::find($id);
        $address->title = $request->title;
        $address->province = $request->province;
        $address->city = $request->city;
        $address->ward = $request->ward;
        $address->address_note = $request->address_note;
        $address->user_id = Auth::user()->id;
        $address->update();
        toast('Address updated successfully', 'success');
        return redirect()->route('address.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $address = ShippingAddress::find($id);
        $address->delete();
        toast('Address deleted successfully', 'success');
        return redirect()->route('address.index');
    }
}
