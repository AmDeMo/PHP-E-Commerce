@extends('layouts.admin')
@section('title', 'Admin · Add Product')
@section('content')

<div class="flex items-center justify-between max-w-2xl mb-6">
    <div>
        <h1 class="text-2xl font-bold">Add New Product</h1>
        <p class="text-sm text-slate-500">Create a catalog item with price, stock, and product photos.</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Back to Products</a>
</div>

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
      class="max-w-2xl bg-white border border-slate-200 rounded-xl p-6 space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium mb-1">Category</label>
        <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id') === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Product Name</label>
        <input name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
        @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Price ($)</label>
            <input name="price" type="number" step="0.01" min="0.01" value="{{ old('price') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('price') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Stock Quantity</label>
            <input name="stock" type="number" min="0" value="{{ old('stock', 10) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('stock') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Product Images (up to 5: jpg, png, webp · max 2MB each)</label>
        <input name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
               class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        @error('images') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        @error('images.*') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <label class="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" checked> <span>Visible in storefront</span>
    </label>
    <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 cursor-pointer">
        Save Product
    </button>
</form>
@endsection
