<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;
use App\Models\User;
use PhpParser\Node\Expr\Cast\String_;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sellers=Seller::all();
       // dd($seller);
       return view('sellers.index',compact('sellers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $users = User::doesntHave('seller')->get();

    return view('sellers.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' =>'required|integer|exists:users,id|unique:sellers,user_id',
            'store_name'=>'required|string|max:255'

        ]);

        $seller=new Seller();
        $seller->user_id=$request->user_id;
    $seller->store_name=$request->store_name;
    $seller->save();
   return redirect()->route('seller.index');

    }

    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    $seller = Seller::with(['user', 'products'])->findOrFail($id);

    return view('sellers.show', compact('seller'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
       $seller= Seller::findOrFail($id);
        return view('sellers.edit',compact('seller'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $request->validate([
         'store_name' => 'required|string|max:255',

        ]);

      $seller= Seller::findOrFail($id);
      $seller->store_name=$request->store_name;
      $seller->save();
         return redirect()->route('seller.index');



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
              $seller= Seller::findOrFail($id);
              $seller->delete();
            return redirect()->route('seller.index');



    }
}
