@extends('layouts.admin')
@section('title', 'Admin · Orders')
@section('content')

<h1 class="text-2xl font-bold mb-6">Customer Orders</h1>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b">
            <tr><th class="p-4">Order</th><th class="p-4">Customer</th><th class="p-4">Total</th><th class="p-4">Status</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($orders as $order)
                <tr>
                    <td class="p-4 font-medium">
                        <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline">#{{ $order->id }}</a>
                    </td>
                    <td class="p-4">{{ $order->user->name }} ({{ $order->user->email }})</td>
                    <td class="p-4 font-semibold">${{ $order->total }}</td>
                    <td class="p-4">
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="rounded border border-slate-300 px-2 py-1 text-sm">
                                @foreach (['pending', 'paid', 'shipped', 'cancelled'] as $status)
                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button class="text-indigo-600 hover:underline cursor-pointer">Save</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-8 text-center text-slate-500">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
