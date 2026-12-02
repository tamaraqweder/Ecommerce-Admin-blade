<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $orders = Order::with('user')->get();
           return view('orders.index', compact('orders'));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();

    return view('orders.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'status' => 'required|string',
    ]);

    $order = new Order();

    $order->user_id = $request->user_id;
    $order->status = $request->status;

    $order->save();

    return redirect()->route('order.index');
}

    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    $order = Order::with(['user', 'orderitems.product'])
        ->findOrFail($id);

    $total = $order->orderitems->sum(function ($item) {
        return $item->unit_price * $item->quantity;
    });

    return view('orders.show', compact('order', 'total'));
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $order = Order::findOrFail($id);
    $users = User::all();

    return view('orders.edit', compact('order', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
        'user_id' => 'required|exists:users,id',
        'status' => 'required|string',
    ]);

    $order = Order::findOrFail($id);

    $order->user_id = $request->user_id;
    $order->status = $request->status;

    $order->save();

    return redirect()->route('order.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $order = Order::findOrFail($id);

    $order->delete();

    return redirect()->route('order.index');
    }
}
