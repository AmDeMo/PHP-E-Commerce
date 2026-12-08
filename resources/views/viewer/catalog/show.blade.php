@extends(auth()->check() && ! auth()->user()->isAdmin() ? 'layouts.buyer' : 'layouts.viewer')
@section('title', $product->name)
@section('content')
<div class="mb-4">
    <a href="{{ route('home') }}" class="text-sm text-slate-600 hover:text-indigo-600">&larr; Back to Shop</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="space-y-3">
        @forelse ($product->images as $img)
            <img src="{{ asset('storage/'.$img->path) }}" alt="{{ $product->name }}" class="w-full rounded-lg border border-slate-200 object-cover max-h-96">
        @empty
            <div class="aspect-square bg-slate-100 rounded-lg flex items-center justify-center text-slate-400">No image uploaded</div>
        @endforelse
    </div>

    <div class="space-y-4">
        <a href="{{ route('home', ['category' => $product->category->slug]) }}"
           class="inline-block text-xs font-semibold uppercase tracking-wide text-indigo-600 hover:underline">
            {{ $product->category->name }}
        </a>
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="text-2xl font-bold text-slate-900">${{ number_format((float) $product->price, 2) }}</p>
        <p class="text-slate-600 leading-relaxed">{{ $product->description }}</p>
        <p class="text-sm {{ $product->stock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
            {{ $product->stock > 0 ? "{$product->stock} available" : 'Out of stock' }}
        </p>

        @if ($product->stock > 0)
            <form method="POST" action="{{ route('cart.add') }}" class="js-add-to-cart flex items-center gap-3 pt-2">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                       class="w-20 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 cursor-pointer">
                    Add to Cart
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
