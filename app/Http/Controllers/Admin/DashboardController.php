<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'books' => DB::table('books')->count(),
            'categories' => DB::table('categories')->count(),
            'orders' => DB::table('orders')->count(),
            'pending_orders' => DB::table('orders')->where('status', 'pending')->count(),
            'users' => DB::table('users')->count(),
            'low_stock' => DB::table('inventory')->where('stock', '<=', 10)->count(),
            'revenue' => DB::table('orders')->where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        $recentOrders = DB::table('orders')
            ->orderByDesc('order_id')
            ->limit(8)
            ->get();

        $topBooks = DB::table('books')
            ->orderByDesc('sold_quantity')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topBooks'));
    }
}
