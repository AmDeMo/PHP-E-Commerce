@extends('layouts.admin')
@section('title', 'Admin Panel · Dashboard')
@section('content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Admin Panel</h1>
        <p class="text-sm text-slate-500">Manage products, inventory, categories, promo codes, and orders.</p>
    </div>
    <a href="{{ route('admin.products.create') }}"
       class="px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
        + Add New Product
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Products</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['products'] }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $stats['active_products'] }} active &middot; {{ $stats['low_stock'] }} low stock</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Categories</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['categories'] }}</p>
        <a href="{{ route('admin.categories.index') }}" class="text-xs text-indigo-600 hover:underline mt-1 inline-block">Manage categories</a>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Orders</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['orders'] }}</p>
        <p class="text-xs text-amber-600 mt-1">{{ $stats['pending_orders'] }} pending</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <p class="text-xs font-medium text-slate-500 uppercase">Revenue</p>
        <p class="text-2xl font-bold mt-1">${{ $stats['revenue'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Excludes cancelled orders</p>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-5 mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold">7-Day Sales Report</h2>
        <span class="text-xs text-slate-500">Live JSON feed</span>
    </div>
    <div class="h-56">
        <canvas id="salesChart" data-sales-url="{{ route('admin.sales.data') }}"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-indigo-600 hover:underline">View all</a>
        </div>
        <table class="w-full text-sm text-left">
            <tbody class="divide-y divide-slate-200">
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="p-4 font-medium"><a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline">#{{ $order->id }}</a></td>
                        <td class="p-4">{{ $order->user->name }}</td>
                        <td class="p-4 capitalize">{{ $order->status }}</td>
                        <td class="p-4 text-right font-semibold">${{ $order->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-500">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold">Low Stock (&le; 5)</h2>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-indigo-600 hover:underline">All products</a>
        </div>
        <table class="w-full text-sm text-left">
            <tbody class="divide-y divide-slate-200">
                @forelse ($lowStockProducts as $product)
                    <tr>
                        <td class="p-4 font-medium"><a href="{{ route('admin.products.edit', $product) }}" class="text-indigo-600 hover:underline">{{ $product->name }}</a></td>
                        <td class="p-4 text-slate-500">{{ $product->category->name }}</td>
                        <td class="p-4 text-right font-semibold text-rose-600">{{ $product->stock }} left</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-6 text-center text-slate-500">All products are well stocked.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const canvas = document.getElementById('salesChart');
    if (!canvas || !canvas.dataset.salesUrl || typeof Chart === 'undefined') return;

    const response = await fetch(canvas.dataset.salesUrl, { headers: { 'Accept': 'application/json' } });
    if (!response.ok) return;
    const payload = await response.json();

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: payload.labels,
            datasets: [{
                label: 'Revenue ($)',
                data: payload.revenues,
                backgroundColor: 'rgba(79, 70, 229, 0.75)',
                borderRadius: 6
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
});
</script>
@endsection
