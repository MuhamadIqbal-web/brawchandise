<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private const SALES_STATUSES = ['processing', 'shipped', 'completed'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $customers = User::where('role', 'customer')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            }))
            ->withCount('orders')
            ->withSum(['orders as spent' => fn ($o) => $o->whereIn('status', self::SALES_STATUSES)], 'total_amount')
            ->withMax('orders', 'created_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }

    public function show(User $customer)
    {
        abort_unless($customer->role === 'customer', 404);

        $orders = $customer->orders()->withCount('items')->latest()->paginate(10);
        $spent = $customer->orders()->whereIn('status', self::SALES_STATUSES)->sum('total_amount');

        return view('admin.customers.show', compact('customer', 'orders', 'spent'));
    }
}