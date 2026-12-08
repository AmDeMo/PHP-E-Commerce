<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel · Online Store')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 flex flex-col md:flex-row">
    <aside class="w-full md:w-64 bg-slate-900 text-slate-100 flex flex-col shrink-0">
        <div class="p-5 border-b border-slate-800 flex items-center justify-between md:block">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold text-white">Store Admin</a>
                <p class="text-xs text-amber-400 mt-0.5">{{ auth()->user()->name }}</p>
            </div>
            <span class="px-2 py-0.5 text-[11px] rounded bg-amber-500/20 text-amber-300 border border-amber-500/30 md:hidden">
                Admin
            </span>
        </div>

        <nav class="p-3 flex-1 flex flex-wrap md:flex-col gap-1 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}"
               class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.index', 'admin.products.edit') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Products
            </a>
            <a href="{{ route('admin.products.create') }}"
               class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.create') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                + Add Product
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Categories
            </a>
            <a href="{{ route('admin.promos.index') }}"
               class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.promos.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Promo Codes
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.orders.*', 'orders.show') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Orders
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 flex items-center justify-between text-xs">
            <a href="{{ route('home') }}" class="text-slate-300 hover:text-white">View Storefront &rarr;</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-rose-400 hover:text-rose-300 cursor-pointer">Logout</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <main class="flex-1 p-6 md:p-8 max-w-6xl w-full">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-800 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-rose-800 text-sm">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
