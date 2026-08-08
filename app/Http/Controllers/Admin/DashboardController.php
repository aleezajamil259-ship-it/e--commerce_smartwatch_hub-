<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'stats' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'orders' => Order::count(),
                'customers' => Customer::count(),
                'revenue' => Order::whereIn('status', ['pending', 'processing', 'completed'])->sum('total'),
            ],
            'recentOrders' => Order::query()
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
