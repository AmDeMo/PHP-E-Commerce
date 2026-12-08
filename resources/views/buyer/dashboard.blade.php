@extends('layouts.buyer')
@section('title', 'Buyer Hub · Online Store')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-slate-500">Your buyer account overview, cart, and order tracking.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            Browse Products
        </a>
        @if ($stats['cart_count'] > 0)
            <a href="{{ route('checkout.show') }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                Checkout ({{ $stats['cart_count'] }})
            </a>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Total Orders</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['orders'] }}</p>
        <a href="{{ route('orders.index') }}" class="text-xs text-indigo-600 hover:underline mt-1 inline-block">View order history</a>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Active / Pending</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['pending_orders'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Orders awaiting fulfillment</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Total Spent</p>
        <p class="text-2xl font-bold mt-1">${{ $stats['total_spent'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Across non-cancelled orders</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Items in Cart</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['cart_count'] }}</p>
        <a href="{{ route('cart.index') }}" class="text-xs text-indigo-600 hover:underline mt-1 inline-block">Open cart</a>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-semibold">Recent Orders</h2>
        <a href="{{ route('orders.index') }}" class="text-xs text-indigo-600 hover:underline">All orders</a>
    </div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="p-4">Order #</th><th class="p-4">Date</th><th class="p-4">Items</th><th class="p-4">Status</th><th class="p-4">Total</th><th class="p-4"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($recentOrders as $order)
                <tr>
                    <td class="p-4 font-medium">#{{ $order->id }}</td>
                    <td class="p-4">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td class="p-4">{{ $order->items_count }}</td>
                    <td class="p-4 capitalize">{{ $order->status }}</td>
                    <td class="p-4 font-semibold">${{ $order->total }}</td>
                    <td class="p-4 text-right"><a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8 text-center text-slate-500">You haven't placed any orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
