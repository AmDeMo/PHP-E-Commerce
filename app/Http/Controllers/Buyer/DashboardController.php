<?php

declare(strict_types=1);

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, CartService $cart): View
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(403);
        }

        $stats = [
            'orders' => $user->orders()->count(),
            'pending_orders' => $user->orders()->where('status', 'pending')->count(),
            'total_spent' => number_format((float) $user->orders()->where('status', '!=', 'cancelled')->sum('total'), 2),
            'cart_count' => $cart->count(),
        ];

        $recentOrders = $user->orders()->withCount('items')->latest()->take(5)->get();

        return view('buyer.dashboard', compact('stats', 'recentOrders'));
    }
}
