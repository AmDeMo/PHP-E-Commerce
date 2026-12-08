@extends('layouts.admin')
@section('title', 'Admin · Promo Codes')
@section('content')

<h1 class="text-2xl font-bold mb-6">Promo Codes</h1>

<form method="POST" action="{{ route('admin.promos.store') }}" class="bg-white border border-slate-200 rounded-xl p-5 mb-6 flex flex-wrap items-end gap-3">
    @csrf
    <div>
        <label class="block text-xs font-medium mb-1">Code</label>
        <input name="code" value="{{ old('code') }}" placeholder="WELCOME10" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
        @error('code') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-xs font-medium mb-1">Discount (%)</label>
        <input name="discount_percent" type="number" min="1" max="90" value="{{ old('discount_percent', 10) }}" required class="w-28 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('discount_percent') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-xs font-medium mb-1">Expires (optional)</label>
        <input name="expires_at" type="date" value="{{ old('expires_at') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        @error('expires_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Create Code</button>
</form>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b">
            <tr><th class="p-4">Code</th><th class="p-4">Discount</th><th class="p-4">Status</th><th class="p-4">Expires</th><th class="p-4 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($promos as $promo)
                <tr>
                    <td class="p-4 font-mono font-semibold">{{ $promo->code }}</td>
                    <td class="p-4">{{ $promo->discount_percent }}%</td>
                    <td class="p-4">{{ $promo->is_active ? 'Active' : 'Disabled' }}</td>
                    <td class="p-4">{{ $promo->expires_at?->format('Y-m-d') ?? 'Never' }}</td>
                    <td class="p-4 text-right space-x-3">
                        <form method="POST" action="{{ route('admin.promos.toggle', $promo) }}" class="inline">
                            @csrf @method('PATCH')
                            <button class="text-indigo-600 hover:underline cursor-pointer">{{ $promo->is_active ? 'Disable' : 'Enable' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-8 text-center text-slate-500">No promo codes yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
