@extends('layouts.admin')
@section('title', 'Admin · Edit Product')
@section('content')

<div class="flex items-center justify-between max-w-2xl mb-6">
    <div>
        <h1 class="text-2xl font-bold">Edit Product</h1>
        <p class="text-sm text-slate-500">{{ $product->name }}</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Back to Products</a>
</div>

<div class="max-w-2xl space-y-6">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
          class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Category</label>
            <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Product Name</label>
            <input name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
            @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Price ($)</label>
                <input name="price" type="number" step="0.01" min="0.01" value="{{ old('price', $product->price) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('price') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stock Quantity</label>
                <input name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('stock') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Add More Product Images (jpg, png, webp · max 2MB each)</label>
            <input name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
                   class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            @error('images') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            @error('images.*') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> <span>Visible in storefront</span>
        </label>
        <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 cursor-pointer">
            Update Product
        </button>
    </form>

    <div class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="font-semibold mb-4">Uploaded Images ({{ $product->images->count() }})</h2>
        @if ($product->images->isEmpty())
            <p class="text-sm text-slate-500">No images uploaded for this product yet.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach ($product->images as $img)
                    <div class="border border-slate-200 rounded-lg p-2 space-y-2">
                        <img src="{{ asset('storage/'.$img->path) }}" alt="{{ $product->name }}" class="w-full aspect-square object-cover rounded">
                        <div class="flex items-center justify-between text-xs">
                            @if ($img->is_primary)
                                <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-medium">Primary</span>
                            @else
                                <form method="POST" action="{{ route('admin.products.images.primary', [$product, $img]) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-indigo-600 hover:underline cursor-pointer">Set Primary</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $img]) }}">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 hover:underline cursor-pointer">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
