<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'revenue' => number_format((float) Order::where('status', '!=', 'cancelled')->sum('total'), 2),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $lowStockProducts = Product::with('category')->where('stock', '<=', 5)->orderBy('stock')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }

    public function salesData(): JsonResponse
    {
        $days = collect(range(6, 0))->map(fn (int $offset): string => Carbon::today()->subDays($offset)->toDateString());

        $grouped = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', Carbon::today()->subDays(6))
            ->get()
            ->groupBy(fn (Order $order): string => $order->created_at->toDateString());

        $labels = [];
        $revenues = [];
        $counts = [];

        foreach ($days as $day) {
            $dayOrders = $grouped->get($day, collect());
            $labels[] = Carbon::parse($day)->format('M d');
            $revenues[] = round((float) $dayOrders->sum('total'), 2);
            $counts[] = $dayOrders->count();
        }

        return response()->json([
            'labels' => $labels,
            'revenues' => $revenues,
            'counts' => $counts,
        ]);
    }
}
