<?php

namespace App\Http\Controllers;

use App\Models\Catigore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;

class CatigoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $catigores=Catigore::all();
      // dd($Catigore);
      return view('catigores.index',compact('catigores'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('catigores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $cat = new Catigore();
    $cat->name = $request->name;

    if ($request->hasFile('image')) {
        $cat->image = $request->file('image')->store('categories', 'public');
    }

    $cat->save();

    return redirect()->route('cat.index');
}

    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    $catigore = Catigore::with('products')->findOrFail($id);

    return view('catigores.show', compact('catigore'));
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cat=Catigore::findOrFail($id);
        return view('catigores.edit',compact('cat'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $cat = Catigore::findOrFail($id);

    $cat->name = $request->name;

    if ($request->hasFile('image')) {

        if ($cat->image) {
            Storage::disk('public')->delete($cat->image);
        }

        $cat->image = $request->file('image')->store('categories', 'public');
    }

    $cat->save();

    return redirect()->route('cat.index');
}    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
       $cat=Catigore::findOrFail($id);
       $cat->delete();
               return redirect()->route('cat.index');



    }
}
