@extends('layouts.buyer')
@section('title', 'My Orders')
@section('content')
<h1 class="text-2xl font-bold mb-6">My Orders</h1>
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="p-4">Order #</th><th class="p-4">Date</th><th class="p-4">Items</th><th class="p-4">Status</th><th class="p-4">Total</th><th class="p-4"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse ($orders as $order)
                <tr>
                    <td class="p-4 font-medium">#{{ $order->id }}</td>
                    <td class="p-4">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td class="p-4">{{ $order->items_count }}</td>
                    <td class="p-4 capitalize">{{ $order->status }}</td>
                    <td class="p-4 font-semibold">${{ $order->total }}</td>
                    <td class="p-4 text-right"><a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8 text-center text-slate-500">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
