<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Catigore;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $products = Product::with(['seller', 'catigore'])->get();
       return view('products.index', compact('products'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sellers = Seller::all();
        $catigores = Catigore::all();
        return view('products.create',compact('sellers','catigores'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
             'name' => 'required|string|max:255',
           'description' => 'nullable|string',
            'catigore_id' => 'required|exists:catigores,id',
         'seller_id' => 'required|exists:sellers,id',
         'price' => 'required|numeric|min:0',
         'quantity' => 'required|integer|min:0',
          'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product=new Product();
        $product->name = $request->name;
        $product->description = $request->description;        
       $product->catigore_id = $request->catigore_id;
         $product->seller_id = $request->seller_id;
        $product->price = $request->price;
         $product->quantity = $request->quantity;
         if ($request->hasFile('image')) {
    $product->image = $request->file('image')->store('products', 'public');
}
        $product->save();
        return redirect()->route('product.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    $product = Product::with(['seller', 'catigore', 'orderitems'])
        ->findOrFail($id);

    return view('products.show', compact('product'));
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    
    {
         $product = Product::findOrFail($id);

    $sellers = Seller::all();
    $catigores = Catigore::all();

    return view('products.edit', compact('product', 'sellers', 'catigores'));
        
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'catigore_id' => 'required|exists:catigores,id',
        'seller_id' => 'required|exists:sellers,id',
        'price' => 'required|numeric|min:0',
        'quantity' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $product = Product::findOrFail($id);

    $product->name = $request->name;
    $product->description = $request->description;
    $product->catigore_id = $request->catigore_id;
    $product->seller_id = $request->seller_id;
    $product->price = $request->price;
    $product->quantity = $request->quantity;

    $oldImage = $product->image;

    if ($request->hasFile('image')) {
        $product->image = $request->file('image')->store('products', 'public');
    }

    $product->save();

    if ($request->hasFile('image') && $oldImage) {
        Storage::disk('public')->delete($oldImage);
    }

    return redirect()->route('product.index');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $product = Product::findOrFail($id);

    $product->delete();

    return redirect()->route('product.index');
}
}
