<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BookStore') }} Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 font-sans text-slate-100 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[272px_minmax(0,1fr)]">
        <aside class="border-b border-slate-800 bg-slate-900 lg:min-h-screen lg:border-b-0 lg:border-r">
            <div class="flex h-full flex-col px-5 py-6">
                <div class="mb-8 flex items-center gap-3">
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600/20 text-lg font-bold text-blue-300">
                        BS
                    </div>
                    <div>
                        <p class="text-lg font-bold text-white">Admin Portal</p>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">BookStore Control</p>
                    </div>
                </div>

                <nav class="space-y-2 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center justify-between rounded-2xl px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Dashboard</span>
                        <span class="text-xs">01</span>
                    </a>
                    <a href="{{ route('admin.books.index') }}"
                        class="flex items-center justify-between rounded-2xl px-4 py-3 {{ request()->routeIs('admin.books.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Books</span>
                        <span class="text-xs">02</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center justify-between rounded-2xl px-4 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Categories</span>
                        <span class="text-xs">03</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center justify-between rounded-2xl px-4 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Users</span>
                        <span class="text-xs">04</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}"
                        class="flex items-center justify-between rounded-2xl px-4 py-3 {{ request()->routeIs('admin.orders.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Orders</span>
                        <span class="text-xs">05</span>
                    </a>
                    <a href="{{ route('admin.messages.index') }}"
                        class="flex items-center justify-between rounded-2xl px-4 py-3 {{ request()->routeIs('admin.messages.*') ? 'bg-slate-100 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>Messages</span>
                        <span class="text-xs">06</span>
                    </a>
                </nav>

                <div class="mt-auto space-y-3 pt-6 text-sm">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="w-full rounded-2xl bg-rose-600 px-4 py-3 font-medium text-white hover:bg-rose-500">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <div
            class="bg-[radial-gradient(circle_at_top_left,_rgba(37,99,235,0.18),_transparent_32%),linear-gradient(180deg,_#f8fafc_0%,_#eef2ff_100%)] text-slate-900">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-10">
                @if (session('success'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>

</html>
