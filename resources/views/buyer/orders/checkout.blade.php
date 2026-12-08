@extends('layouts.buyer')
@section('title', 'Checkout')
@section('content')
<div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-xl p-6 space-y-6">
    <h1 class="text-2xl font-bold">Checkout</h1>

    <div class="border-b border-slate-200 pb-4 space-y-2 text-sm">
        @foreach ($items as $item)
            <div class="flex justify-between">
                <span>{{ $item['product']->name }} &times; {{ $item['quantity'] }}</span>
                <span class="font-medium">${{ $item['subtotal'] }}</span>
            </div>
        @endforeach
        <div class="flex justify-between text-base font-bold pt-2 border-t border-slate-100">
            <span>Subtotal</span><span>${{ $total }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Full Name</label>
            <input name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('shipping_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Shipping Address</label>
            <textarea name="shipping_address" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('shipping_address') }}</textarea>
            @error('shipping_address') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Phone</label>
                <input name="shipping_phone" value="{{ old('shipping_phone') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('shipping_phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Promo Code (optional)</label>
                <input name="promo_code" value="{{ old('promo_code') }}" placeholder="e.g. WELCOME10" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
                @error('promo_code') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <button class="w-full py-2.5 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700 cursor-pointer">
            Place Order
        </button>
    </form>
</div>
@endsection
