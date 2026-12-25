<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce\Order;
use App\Models\Ecommerce\Product;
use App\Models\User\User;
use App\Services\AdminBoard;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = auth()->user();

        // Pendapatan hanya dari pesanan lunas yang tidak dibatalkan atau di-refund
        $paidOrders = fn () => Order::where('payment_status', 'paid')->where('status', '!=', 'cancelled');

        $stats = [
            'revenue'         => (float) $paidOrders()->sum('total'),
            'paid_orders'     => $paidOrders()->count(),
            'total_orders'    => Order::count(),
            'active_products' => Product::published()->count(),
            'total_users'     => User::count(),
        ];

        $groups = AdminBoard::groups($admin);
        $pendingTotal = AdminBoard::pendingTotal($groups);

        // Kabar terbaru (sama dengan Kotak Update)
        $latestNews = $admin->notifications()->latest()->take(6)->get();
        $unreadNews = $admin->unreadNotifications()->count();

        $ordersPerDay = collect(range(29, 0))->map(function ($i) {
            $date = now()->subDays($i);
            return ['date' => $date->format('d M'), 'count' => Order::whereDate('created_at', $date->format('Y-m-d'))->count()];
        });

        $revenuePerMonth = collect(range(5, 0))->map(function ($i) use ($paidOrders) {
            $date = now()->subMonthsNoOverflow($i);
            return [
                'month' => $date->format('M'),
                'total' => $paidOrders()->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('total'),
            ];
        });

        $topProducts = Product::published()->withCount('orderItems')->orderByDesc('order_items_count')->take(5)->get();
        $recentOrders = Order::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'stats', 'groups', 'pendingTotal', 'latestNews', 'unreadNews',
            'ordersPerDay', 'revenuePerMonth', 'topProducts', 'recentOrders'
        ));
    }
}
