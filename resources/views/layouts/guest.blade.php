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

<body
    class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(173,199,247,0.38),_transparent_28%),linear-gradient(180deg,_#f8fafc_0%,_#e2e8f0_100%)] font-sans text-slate-900 antialiased">
    <div class="mx-auto flex min-h-screen max-w-7xl flex-col justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div
            class="grid overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] lg:grid-cols-[1.05fr_0.95fr]">
            <div class="relative hidden overflow-hidden bg-[#1a365d] p-10 text-white lg:block">
                <div class="absolute right-0 top-0 h-56 w-56 rounded-full bg-blue-300/20 blur-3xl"></div>
                <a href="{{ route('books.index') }}"
                    class="inline-flex items-center gap-3 text-lg font-bold tracking-tight">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10">BS</span>
                    <span>Book Store</span>
                </a>

                <div class="relative mt-16 max-w-xl">
                    <h1 class="mt-5 text-5xl font-bold leading-tight">Login.</h1>
                    <p class="mt-6 text-base leading-8 text-blue-100">Sebuah Website untuk penjualan buku sederhana.</p>
                </div>
            </div>

            <div class="bg-white px-6 py-8 sm:px-10 lg:px-12 lg:py-12">
                <div class="mb-8 flex items-center justify-between lg:hidden">
                    <a href="{{ route('books.index') }}" class="text-xl font-bold tracking-tight text-[#002045]">Book
                        Store</a>
                    <a href="{{ route('books.index') }}"
                        class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Catalog</a>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>
