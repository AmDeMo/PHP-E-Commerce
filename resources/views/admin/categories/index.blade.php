@extends('layouts.admin')
@section('title', 'Admin · Categories')
@section('content')

<h1 class="text-2xl font-bold mb-6">Manage Categories</h1>

<form method="POST" action="{{ route('admin.categories.store') }}" class="mb-6">
    @csrf
    <div class="flex gap-2">
        <input name="name" value="{{ old('name') }}" placeholder="New category name" required class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
        <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm cursor-pointer">Add Category</button>
    </div>
    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
</form>

<div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b"><tr><th class="p-4">Name</th><th class="p-4">Products</th><th class="p-4"></th></tr></thead>
        <tbody class="divide-y">
            @foreach ($categories as $category)
                <tr>
                    <td class="p-4 font-medium">{{ $category->name }}</td>
                    <td class="p-4">{{ $category->products_count }}</td>
                    <td class="p-4 text-right">
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
