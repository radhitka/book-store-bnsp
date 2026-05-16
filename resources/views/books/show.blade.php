@extends('layouts.app')

@section('content')
    <div class="grid gap-6 rounded-[2rem] border border-slate-200 bg-white p-6 md:grid-cols-[1.05fr_1.2fr] md:p-8">
        <div class="rounded-[1.75rem] bg-[linear-gradient(180deg,#dbeafe_0%,#f8fafc_100%)] p-6">
            <div class="overflow-hidden rounded-[1.5rem] border border-white/60 bg-white/40">
                @if ($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                        class="aspect-[4/5] w-full object-cover">
                @else
                    <div class="flex aspect-[4/5] items-center justify-center text-8xl font-bold text-[#1a365d]/20">
                        {{ strtoupper(substr($book->title, 0, 1)) }}
                    </div>
                @endif
            </div>
        </div>
        <div class="flex flex-col justify-between rounded-[1.75rem] bg-slate-50 p-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">
                    {{ $book->category->name ?? 'Book Detail' }}</p>
                <h1 class="mt-3 text-4xl font-bold tracking-tight text-slate-900">{{ $book->title }}</h1>
                <p class="mt-3 text-sm text-slate-500">by {{ $book->author ?: 'Penulis belum diisi' }}</p>
                <p class="mt-6 text-base leading-8 text-slate-600">
                    {{ $book->description ?: 'Deskripsi buku belum ditambahkan.' }}</p>
            </div>

            <div class="mt-8 border-t border-slate-200 pt-6">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Harga</p>
                        <p class="mt-2 text-3xl font-bold text-[#1a365d]">Rp {{ number_format($book->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white px-4 py-3 text-right shadow-sm">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Stok</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $book->stock }} tersedia</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('cart.add', $book) }}" class="mt-6 flex flex-wrap items-center gap-3">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ max($book->stock, 1) }}"
                        @disabled($book->stock < 1)
                        class="w-24 rounded-full border-slate-200 bg-white px-4 py-3 disabled:cursor-not-allowed disabled:bg-slate-100" />
                    @if ($book->stock > 0)
                        <button
                            class="rounded-full bg-[#1a365d] px-5 py-3 text-sm font-semibold text-white hover:bg-[#002045]">Add
                            to Cart</button>
                    @else
                        <button type="button"
                            class="cursor-not-allowed rounded-full bg-slate-300 px-5 py-3 text-sm font-semibold text-white">Stok
                            Habis</button>
                    @endif
                    <a href="{{ route('books.index') }}"
                        class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-white">Back
                        to Catalog</a>
                </form>
            </div>
        </div>
    </div>
@endsection
