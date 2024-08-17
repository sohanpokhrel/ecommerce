<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Stores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VendorRequestController extends Controller
{
    public function vendor_request(Request $request){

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

        toast('Your request has been submitted successfully. Your password is '.$password, 'success');
        return redirect()->route('home');
    }
}
