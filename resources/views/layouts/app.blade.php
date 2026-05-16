<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BookStore') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f7fafc] font-sans antialiased text-slate-800">
    <div
        class="min-h-screen bg-[radial-gradient(circle_at_top_right,_rgba(173,199,247,0.35),_transparent_28%),linear-gradient(180deg,_#f7fafc_0%,_#eef2f7_100%)]">
        <nav class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-6">
                    <a href="{{ route('books.index') }}" class="text-xl font-bold tracking-tight text-[#002045]">Book
                        Store</a>
                    <div class="hidden items-center gap-4 text-sm font-medium md:flex">
                        <a href="{{ route('books.index') }}" class="hover:text-blue-700">Catalog</a>
                        <a href="{{ route('about') }}" class="hover:text-blue-700">About Us</a>
                        <a href="{{ route('contact.show') }}" class="hover:text-blue-700">Contact</a>
                        <a href="{{ route('cart.index') }}" class="hover:text-blue-700">Cart</a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="hover:text-blue-700">Pesanan</a>
                            <a href="{{ route('dashboard') }}" class="hover:text-blue-700">Dashboard</a>
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}"
                                    class="rounded-full bg-slate-900 px-3 py-1.5 text-white">Admin</a>
                            @endif
                        @endauth
                    </div>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    @auth
                        <span class="hidden text-slate-500 sm:inline">Hi, {{ auth()->user()->name }}</span>
                        <a href="{{ route('profile.edit') }}"
                            class="rounded-full border border-slate-200 px-3 py-2 hover:bg-slate-50">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                class="rounded-full bg-slate-900 px-3 py-2 text-white hover:bg-slate-700">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-full border border-slate-200 px-3 py-2 hover:bg-slate-50">Login</a>
                        <a href="{{ route('register') }}"
                            class="rounded-full bg-[#1a365d] px-3 py-2 text-white hover:bg-[#002045]">Register</a>
                    @endauth
                </div>
            </div>
        </nav>

        @if (isset($header))
            <header class="border-b border-slate-200 bg-white/70 backdrop-blur">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="rounded-[2rem]">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </div>
        </main>
    </div>
</body>

</html>
