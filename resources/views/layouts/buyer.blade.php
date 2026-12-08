<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Buyer Portal · Online Store')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col">
    <header class="bg-white border-b border-indigo-200 sticky top-0 z-30 shadow-xs">
        <nav class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">Online Store</a>
                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Buyer
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home', 'products.show') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">
                    Shop
                </a>
                <a href="{{ route('buyer.dashboard') }}" class="{{ request()->routeIs('buyer.dashboard') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">
                    Buyer Hub
                </a>
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">
                    My Orders
                </a>
                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1 {{ request()->routeIs('cart.*', 'checkout.*') ? 'text-indigo-600 font-semibold' : 'hover:text-indigo-600' }}">
                    <span>Cart</span>
                    <span id="cart-count" class="px-2 py-0.5 text-xs rounded-full bg-indigo-600 text-white">
                        {{ app(\App\Services\CartService::class)->count() }}
                    </span>
                </a>

                <span class="text-slate-300">|</span>
                <span class="text-slate-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-rose-600 hover:underline cursor-pointer">Logout</button>
                </form>
            </div>
        </nav>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-800 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-rose-800 text-sm">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <div id="ajax-toast" class="hidden"></div>

    <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Online Store &middot; Buyer Portal
    </footer>
</body>
</html>
