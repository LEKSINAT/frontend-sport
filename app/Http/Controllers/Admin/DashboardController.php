<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'productCount' => Product::count(),
            'orderCount' => Order::count(),
            'userCount' => User::where('role', 'customer')->count(),
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
            'revenue' => Order::sum('total_amount'),
        ]);
    }
}
