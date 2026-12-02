<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalOrders     = Order::count();
        $pendingOrders   = Order::where('status', 'Menunggu')->count();

        $latestOrders = Order::latest('order_id')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalCategories', 'totalOrders', 'pendingOrders', 'latestOrders'
        ));
    }
}