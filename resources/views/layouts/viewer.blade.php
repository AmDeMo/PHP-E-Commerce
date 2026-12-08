<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Online Store')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col">
    @guest
        <div class="bg-indigo-50 border-b border-indigo-100 text-indigo-800 text-xs py-1.5 px-4 text-center">
            Browsing as <strong>Viewer (Guest)</strong> &mdash;
            <a href="{{ route('register') }}" class="underline font-medium">Create a Buyer account</a> or
            <a href="{{ route('login') }}" class="underline font-medium">Sign in</a> to place orders.
        </div>
    @endguest

    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <nav class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">Online Store</a>

            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home', 'products.show') ? 'text-indigo-600' : 'hover:text-indigo-600' }}">
                    Browse Shop
                </a>
                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1 hover:text-indigo-600">
                    <span>Cart</span>
                    <span id="cart-count" class="px-2 py-0.5 text-xs rounded-full bg-indigo-600 text-white">
                        {{ app(\App\Services\CartService::class)->count() }}
                    </span>
                </a>

                @auth
                    <span class="text-slate-300">|</span>
                    <span class="text-slate-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-rose-600 hover:underline cursor-pointer">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Sign In</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                        Register
                    </a>
                @endauth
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
        &copy; {{ date('Y') }} Online Store &middot; Public Storefront
    </footer>
</body>
</html>
