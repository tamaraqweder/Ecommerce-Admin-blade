<?php

namespace App\Http\Controllers;

use App\Models\Orderitem;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
class OrderitemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderitems=Orderitem::with(['order','product'])->get();
            return view('orderitems.index', compact('orderitems'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $orders = Order::all();
    $products = Product::all();

    return view('orderitems.create', compact('orders', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'product_id' => 'required|exists:products,id',
        'unit_price' => 'required|numeric|min:0',
        'quantity' => 'required|integer|min:1',
    ]);

    $orderitem = new Orderitem();

    $orderitem->order_id = $request->order_id;
    $orderitem->product_id = $request->product_id;
    $orderitem->unit_price = $request->unit_price;
    $orderitem->quantity = $request->quantity;

    $orderitem->save();

    return redirect()->route('orderitem.index');
}

    /**
     * Display the specified resource.
     */
    public function show(Orderitem $orderitem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
            $orderitem = Orderitem::findOrFail($id);
    $orders = Order::all();
    $products = Product::all();

    return view('orderitems.edit', compact('orderitem', 'orders', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
        'order_id' => 'required|exists:orders,id',
        'product_id' => 'required|exists:products,id',
        'unit_price' => 'required|numeric|min:0',
        'quantity' => 'required|integer|min:1',
    ]);

    $orderitem = Orderitem::findOrFail($id);

    $orderitem->order_id = $request->order_id;
    $orderitem->product_id = $request->product_id;
    $orderitem->unit_price = $request->unit_price;
    $orderitem->quantity = $request->quantity;

    $orderitem->save();

    return redirect()->route('orderitem.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $orderitem = Orderitem::findOrFail($id);

    $orderitem->delete();

    return redirect()->route('orderitem.index');
    }
}
