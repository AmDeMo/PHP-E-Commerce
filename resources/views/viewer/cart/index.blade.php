@extends(auth()->check() && ! auth()->user()->isAdmin() ? 'layouts.buyer' : 'layouts.viewer')
@section('title', 'Shopping Cart')
@section('content')
<h1 class="text-2xl font-bold mb-6">Shopping Cart</h1>

@if ($items->isEmpty())
    <div class="bg-white border border-slate-200 rounded-xl p-8 text-center">
        <p class="text-slate-600 mb-4">Your cart is empty.</p>
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm">Browse Products</a>
    </div>
@else
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="p-4">Product</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Quantity</th>
                    <th class="p-4">Subtotal</th>
                    <th class="p-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($items as $item)
                    <tr>
                        <td class="p-4 font-medium">{{ $item['product']->name }}</td>
                        <td class="p-4">${{ number_format((float) $item['product']->price, 2) }}</td>
                        <td class="p-4">
                            <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="{{ $item['product']->stock }}"
                                       class="w-16 rounded border border-slate-300 px-2 py-1">
                                <button class="text-indigo-600 hover:underline cursor-pointer">Update</button>
                            </form>
                        </td>
                        <td class="p-4 font-semibold">${{ $item['subtotal'] }}</td>
                        <td class="p-4 text-right">
                            <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 hover:underline cursor-pointer">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="p-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <span class="text-lg font-bold">Total: ${{ $total }}</span>

            @auth
                @if (auth()->user()->isAdmin())
                    <span class="text-xs text-slate-600 bg-slate-100 border border-slate-200 px-3 py-2 rounded-lg">
                        Checkout is available for buyer accounts.
                    </span>
                @else
                    <a href="{{ route('checkout.show') }}" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                        Proceed to Checkout
                    </a>
                @endif
            @else
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
                        Sign In to Checkout
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium hover:bg-slate-100">
                        Create Buyer Account
                    </a>
                </div>
            @endauth
        </div>
    </div>
@endif
@endsection
