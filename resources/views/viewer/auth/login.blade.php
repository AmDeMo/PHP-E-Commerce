@extends('layouts.viewer')
@section('title', 'Sign In')
@section('content')
<div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
    <h1 class="text-xl font-bold mb-1">Sign In</h1>
    <p class="text-sm text-slate-500 mb-4">Sign in to your account to continue.</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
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
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember"> <span>Remember me</span>
        </label>
        <button class="w-full py-2 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 cursor-pointer">Login</button>
    </form>

    <p class="mt-4 text-xs text-center text-slate-500">
        New here? <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Create a Buyer account</a>
    </p>
</div>
@endsection
