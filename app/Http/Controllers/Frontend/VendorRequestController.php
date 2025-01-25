<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\VendorId;
use App\Models\Admin;
use App\Models\Stores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class VendorRequestController extends Controller
{
    public function vendor_request(Request $request)
    {

        $request->validate([
            'vendor_name' => 'required|string|max:255',
            'store_name' => 'required|string|max:255',
            'vendor_phone' => 'required|numeric',
            'vendor_email' => 'required|email|max:255',
            'vendor_address' => 'required|string|max:255',
            'store_description' => 'required|string',
        ]);
        

        $password = rand(100000, 999999);
        $admin = new Admin();
        $admin->name = $request->vendor_name;
        $admin->email = $request->vendor_email;
        $admin->phone = $request->vendor_phone;
        $admin->password = Hash::make($password);
        $admin->save();

        $store = new Stores();
        $store->admin_id = $admin->id;
        $store->email = $request->vendor_email;
        $store->address = $request->vendor_address;
        $store->phone = $request->vendor_phone;
        $store->name = $request->store_name;
        $store->description = $request->store_description;
        $store->save();

        $data = [
            'name' => $request->vendor_name,
            'subject' => 'Your Store',
            'body' => 'Your vendor id has been created successfully. Your password is ' . $password,
        ];

        Mail::to($request->vendor_email)->send(new VendorId($data));

        toast('Your request has been submitted successfully. Your password will be sent to you via email.', 'success');
        return redirect()->route('home');
    }
}
