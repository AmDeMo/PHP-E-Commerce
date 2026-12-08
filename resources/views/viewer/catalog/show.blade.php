@extends(auth()->check() && ! auth()->user()->isAdmin() ? 'layouts.buyer' : 'layouts.viewer')
@section('title', $product->name)
@section('content')
<div class="mb-4">
    <a href="{{ route('home') }}" class="text-sm text-slate-600 hover:text-indigo-600">&larr; Back to Shop</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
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
        @if ($product->reviews->isNotEmpty())
            <p class="text-sm font-medium text-amber-600">
                &#9733; {{ number_format((float) $averageRating, 1) }} / 5 ({{ $product->reviews->count() }} {{ Str::plural('review', $product->reviews->count()) }})
            </p>
        @endif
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

<div class="bg-white border border-slate-200 rounded-xl p-6 space-y-6">
    <h2 class="text-xl font-bold">Customer Reviews</h2>

    @auth
        @if (! auth()->user()->isAdmin())
            <form method="POST" action="{{ route('reviews.store', $product) }}" class="border-b border-slate-200 pb-6 space-y-3 max-w-xl">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Your Rating</label>
                    <select name="rating" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ([5, 4, 3, 2, 1] as $stars)
                            <option value="{{ $stars }}" @selected((int) old('rating', 5) === $stars)>{{ $stars }} {{ Str::plural('Star', $stars) }}</option>
                        @endforeach
                    </select>
                    @error('rating') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Comment (optional)</label>
                    <textarea name="comment" rows="3" placeholder="Share your experience with this product..."
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('comment') }}</textarea>
                    @error('comment') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">
                    Submit Review
                </button>
            </form>
        @endif
    @else
        <p class="text-sm text-slate-500 border-b border-slate-200 pb-4">
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-medium">Sign in</a> as a Buyer to write a review.
        </p>
    @endauth

    <div class="space-y-4">
        @forelse ($product->reviews as $review)
            <div class="border border-slate-100 rounded-lg p-4 bg-slate-50">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-semibold">{{ $review->user->name }}</span>
                    <span class="text-amber-600 font-medium">&#9733; {{ $review->rating }}/5</span>
                </div>
                @if ($review->comment)
                    <p class="text-sm text-slate-700 mt-2">{{ $review->comment }}</p>
                @endif
                <p class="text-xs text-slate-400 mt-1">{{ $review->created_at->format('Y-m-d') }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">No reviews yet. Be the first to review this product!</p>
        @endforelse
    </div>
</div>
@endsection
