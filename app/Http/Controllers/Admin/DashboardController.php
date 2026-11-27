<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'toVerify' => Order::where('status', 'pending_verification')->count(),
            'toShip' => Order::where('status', 'processing')->count(),
            'toRefund' => Order::needsRefund()->count(),
            'todayCount' => Order::whereDate('created_at', today())->count(),
            'monthSales' => (int) Order::whereIn('status', ['processing', 'shipped', 'completed'])
                ->where('created_at', '>=', now()->startOfMonth())
                ->sum('total_amount'),
            'orderCount' => Order::count(),
            'productCount' => Product::count(),
            'outOfStock' => Product::where('stock', 0)->count(),
            'lowStock' => Product::where('is_active', true)
                ->where('stock', '<=', 5)
                ->orderBy('stock')->orderBy('name')
                ->take(6)->get(),
            'recent' => Order::latest()->take(6)->get(),
        ]);
    }
}