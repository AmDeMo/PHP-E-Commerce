@extends(auth()->check() && ! auth()->user()->isAdmin() ? 'layouts.buyer' : 'layouts.viewer')
@section('title', 'Shop · Online Store')
@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Product Catalog</h1>
        <p class="text-sm text-slate-500">Browse our curated collection and filter by category.</p>
    </div>

    <form method="GET" action="{{ route('home') }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search products..."
               class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
        <select name="category" onchange="this.form.submit()"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm cursor-pointer">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                    {{ $category->name }} ({{ $category->products_count }})
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm hover:bg-slate-900 cursor-pointer">Search</button>
        @if ($search !== '' || $categorySlug !== '')
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-600 hover:bg-slate-100">
                Reset
            </a>
        @endif
    </form>
</div>

<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('home', array_filter(['search' => $search])) }}"
       class="px-3.5 py-1.5 rounded-full text-sm font-medium border {{ $categorySlug === '' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:border-indigo-300' }}">
        All ({{ $totalProductsCount }})
    </a>
    @foreach ($categories as $category)
        <a href="{{ route('home', array_filter(['category' => $category->slug, 'search' => $search])) }}"
           class="px-3.5 py-1.5 rounded-full text-sm font-medium border {{ $categorySlug === $category->slug ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:border-indigo-300' }}">
            {{ $category->name }} ({{ $category->products_count }})
        </a>
    @endforeach
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($products as $product)
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col">
            <a href="{{ route('products.show', $product) }}" class="aspect-[4/3] bg-slate-100 flex items-center justify-center overflow-hidden">
                @if ($product->primaryImage)
                    <img src="{{ asset('storage/'.$product->primaryImage->path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-slate-400 text-sm">No image</span>
                @endif
            </a>
            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                <div>
                    <a href="{{ route('home', ['category' => $product->category->slug]) }}"
                       class="text-xs font-medium text-indigo-600 hover:underline">
                        {{ $product->category->name }}
                    </a>
                    <a href="{{ route('products.show', $product) }}" class="block font-semibold text-lg hover:text-indigo-600 mt-0.5">
                        {{ $product->name }}
                    </a>
                    @if ($product->reviews_count > 0)
                        <p class="text-xs text-amber-600 font-medium mt-0.5">
                            &#9733; {{ number_format((float) $product->reviews_avg_rating, 1) }} ({{ $product->reviews_count }})
                        </p>
                    @endif
                    <p class="text-sm text-slate-600 line-clamp-2 mt-1">{{ $product->description }}</p>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-lg font-bold">${{ number_format((float) $product->price, 2) }}</span>
                        <span class="block text-xs {{ $product->stock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $product->stock > 0 ? "{$product->stock} in stock" : 'Out of stock' }}
                        </span>
                    </div>

                    @if ($product->stock > 0)
                        <form method="POST" action="{{ route('cart.add') }}" class="js-add-to-cart">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">
                                Add to Cart
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="col-span-full text-center text-slate-500 py-12">No products found.</p>
    @endforelse
</div>

<div class="mt-8">{{ $products->links() }}</div>
@endsection
