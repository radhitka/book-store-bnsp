@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Admin Dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Monitor data buku, user, pesanan, dan pesan masuk.</p>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Kategori</p>
            <p class="mt-2 text-2xl font-bold">{{ $categories }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Buku</p>
            <p class="mt-2 text-2xl font-bold">{{ $books }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">User</p>
            <p class="mt-2 text-2xl font-bold">{{ $users }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pesanan</p>
            <p class="mt-2 text-2xl font-bold">{{ $orders }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pesan</p>
            <p class="mt-2 text-2xl font-bold">{{ $messages }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.categories.index') }}" class="rounded-2xl bg-blue-600 p-6 text-white shadow-sm">Kelola
            Kategori</a>
        <a href="{{ route('admin.books.index') }}" class="rounded-2xl bg-slate-900 p-6 text-white shadow-sm">Kelola Buku</a>
        <a href="{{ route('admin.users.index') }}" class="rounded-2xl bg-emerald-600 p-6 text-white shadow-sm">Daftar
            User</a>
        <a href="{{ route('admin.orders.index') }}" class="rounded-2xl bg-amber-500 p-6 text-white shadow-sm">Lihat
            Pesanan</a>
    </div>
@endsection
