@extends('layouts.admin')
@section('title', 'Admin · Products')
@section('content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Manage Products</h1>
        <p class="text-sm text-slate-500">Add, edit, upload images, or remove catalog items.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap gap-2">
            <input name="search" value="{{ $search }}" placeholder="Search products..."
                   class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <select name="category" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm cursor-pointer">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button class="px-3 py-2 rounded-lg bg-slate-800 text-white text-sm cursor-pointer">Search</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            + Add Product
        </a>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b">
            <tr>
                <th class="p-4">Image</th>
                <th class="p-4">Name</th>
                <th class="p-4">Category</th>
                <th class="p-4">Price</th>
                <th class="p-4">Stock</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($products as $product)
                <tr>
                    <td class="p-4">
                        @if ($product->primaryImage)
                            <img src="{{ asset('storage/'.$product->primaryImage->path) }}" alt="{{ $product->name }}"
                                 class="w-12 h-12 rounded-lg object-cover border border-slate-200">
                        @else
                            <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400">
                                None
                            </div>
                        @endif
                    </td>
                    <td class="p-4 font-medium">{{ $product->name }}</td>
                    <td class="p-4">{{ $product->category->name }}</td>
                    <td class="p-4">${{ $product->price }}</td>
                    <td class="p-4">{{ $product->stock }}</td>
                    <td class="p-4">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="p-4 text-right space-x-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-8 text-center text-slate-500">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
