@extends('layouts.viewer')
@section('title', 'Create Buyer Account')
@section('content')
<div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
    <h1 class="text-xl font-bold mb-1">Create Buyer Account</h1>
    <p class="text-sm text-slate-500 mb-4">Register to place orders and view your order history.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input name="password" type="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Confirm Password</label>
            <input name="password_confirmation" type="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <button class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 cursor-pointer">Register</button>
    </form>
</div>
@endsection
