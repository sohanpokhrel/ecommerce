<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Cache\RedisTagSet;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $company = Company::first();
        return view('admin.company.index', compact('company'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'phone' => 'required|max:15',
            'email' => 'required|max:50',
            'logo' => 'required|file|max:4096',
            'location' => 'required',
            'terms' => 'required',
            'policy' => 'required',
        ]);
        $company = new Company();
        $company->name = $request->name;
        $company->phone = $request->phone;
        $company->email = $request->email;
        $company->location = $request->location;
        $company->facebook = $request->facebook;
        $company->youtube = $request->youtube;
        $company->instagram = $request->instagram;
        $company->x = $request->x;
        $company->pan_num = $request->pan_num;
        $company->reg_num = $request->reg_num;
        $company->play_store_link = $request->play_store_link;
        $company->app_store_link = $request->app_store_link;
        $company->terms = $request->terms;
        $company->policy = $request->policy;

        if ($request->hasFile('logo')) {
            $logo = $request->logo;
            $logoName = time() . "." . $logo->getClientOriginalExtension();
            $logo->move('images', $logoName);
            $company->logo = 'images/' . $logoName;
        }
        $company->save();

        toast("Your company has been created Successufully!", 'success');
        return redirect()->route('admin.company.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $company = Company::find($id);
        return view('admin.company.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:50',
            'phone' => 'required|max:15',
            'email' => 'required|max:50',
            'location' => 'required',
            'terms' => 'required',
            'policy' => 'required',
        ]);
        $company = Company::find($id);
        $company->name = $request->name;
        $company->phone = $request->phone;
        $company->email = $request->email;
        $company->location = $request->location;
        $company->facebook = $request->facebook;
        $company->youtube = $request->youtube;
        $company->instagram = $request->instagram;
        $company->x = $request->x;
        $company->pan_num = $request->pan_num;
        $company->reg_num = $request->reg_num;
        $company->play_store_link = $request->play_store_link;
        $company->app_store_link = $request->app_store_link;
        $company->terms = $request->terms;
        $company->policy = $request->policy;

        if ($request->hasFile('logo')) {
            $logo = $request->logo;
            $logoName = time() . "." . $logo->getClientOriginalExtension();
            $logo->move('images', $logoName);
            $company->logo = 'images/' . $logoName;
        }
        $company->update();

        toast("Changes Saved Successufully!", 'success');
        return redirect()->route('admin.company.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::find($id);
        $company->delete();
        return redirect()->route('admin.company.index');
    }
}
