<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousels;
use Illuminate\Http\Request;

class CarouselController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carousels = Carousels::orderBy('id', 'desc')->get();
        return view('admin.carousel.index', compact('carousels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.carousel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
        ]);

        $carousel = new Carousels();
        $carousel->title = $request->title;

        if ($request->hasFile('image')) {
            $image = $request->image;
            $imageName = time() . "." . $image->getClientOriginalExtension();
            $image->move('images', $imageName);
            $carousel->image = 'images/' . $imageName;
        }

        $carousel->save();
        toast("Carousel created successfully", "success");
        return redirect()->route('admin.carousel.create');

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
        $carousel = Carousels::find($id);
        return view('admin.carousel.edit', compact('carousel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $carousel = Carousels::find($id);
        $carousel->title = $request->title;
        $carousel->status = $request->status;

        if ($request->hasFile('image')) {
            $image = $request->image;
            $imageName = time() . "." . $image->getClientOriginalExtension();
            $image->move('images', $imageName);
            $carousel->image = 'images/' . $imageName;
        }

        $carousel->update();
        toast("Carousel updated successfully", 'success');
        return redirect()->route('admin.carousel.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $carousel = Carousels::find($id);
        $carousel->delete();
        toast("Carousel deleted successfully", 'success');
        return redirect()->route('admin.carousel.index');
    }
}
