@extends('layouts.app')

@section('content')
    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 md:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">About Us</p>
        <h2 class="mt-3 text-4xl font-bold tracking-tight text-[#002045]">Tentang BookStore</h2>
        <p class="mt-5 max-w-3xl text-base leading-8 text-slate-600">
            BookStore adalah aplikasi toko buku sederhana berbasis Laravel yang memudahkan user untuk melihat katalog,
            menambahkan buku ke keranjang, dan membuat pesanan. Admin dapat mengelola kategori, data buku, serta
            memantau pesanan dari user.
        </p>
    </div>
@endsection
