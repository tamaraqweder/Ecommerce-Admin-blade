<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Seller;
use App\Models\Catigore;
use App\Models\Product;
use App\Models\Order;
use App\Models\Orderitem;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $sellersCount = Seller::count();
        $categoriesCount = Catigore::count();
        $productsCount = Product::count();
        $ordersCount = Order::count();
        $orderitemsCount = Orderitem::count();

        $revenue = Orderitem::join('orders', 'orderitems.order_id', '=', 'orders.id')
            ->whereNull('orders.deleted_at')
            ->selectRaw('SUM(orderitems.unit_price * orderitems.quantity) as total')
            ->value('total') ?? 0;

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'usersCount',
            'sellersCount',
            'categoriesCount',
            'productsCount',
            'ordersCount',
            'orderitemsCount',
            'revenue',
            'recentOrders'
        ));
    }
}
