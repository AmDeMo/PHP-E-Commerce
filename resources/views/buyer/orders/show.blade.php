@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.buyer')
@section('title', 'Order #'.$order->id)
@section('content')
<div class="max-w-3xl bg-white border border-slate-200 rounded-xl p-6 space-y-6">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-2xl font-bold">Order #{{ $order->id }}</h1>
            <p class="text-sm text-slate-500">Status: <span class="capitalize font-semibold text-slate-800">{{ $order->status }}</span></p>
        </div>
        <div class="text-right">
            <span class="text-xl font-bold">${{ $order->total }}</span>
            @if ((float) $order->discount > 0)
                <p class="text-xs text-emerald-600">Promo {{ $order->promo_code }} (-${{ $order->discount }})</p>
            @endif
        </div>
    </div>

    <div class="text-sm text-slate-600 border-t border-b border-slate-200 py-4">
        <p><strong>Ship to:</strong> {{ $order->shipping_name }} ({{ $order->shipping_phone }})</p>
        <p>{{ $order->shipping_address }}</p>
    </div>

    <table class="w-full text-sm text-left">
        <thead><tr class="border-b"><th class="py-2">Product</th><th class="py-2">Unit Price</th><th class="py-2">Qty</th><th class="py-2 text-right">Subtotal</th></tr></thead>
        <tbody class="divide-y">
            @foreach ($order->items as $item)
                <tr>
                    <td class="py-2">{{ $item->product?->name ?? 'Product removed' }}</td>
                    <td class="py-2">${{ $item->unit_price }}</td>
                    <td class="py-2">{{ $item->quantity }}</td>
                    <td class="py-2 text-right">${{ number_format((float) $item->unit_price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
