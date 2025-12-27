<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // COUNT
        $productCount = Product::count();
        $orderCount   = Order::count();
        $userCount    = User::where('role', 'user')->count();

        // STATUS COUNT
        $statusCount = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // PENDAPATAN PER STATUS
        $revenue = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->select(
                'orders.status',
                DB::raw('SUM(order_items.qty * order_items.price) as total')
            )
            ->groupBy('orders.status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact(
            'productCount',
            'orderCount',
            'userCount',
            'statusCount',
            'revenue'
        ));
    }
}
