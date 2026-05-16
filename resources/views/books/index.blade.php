@extends('layouts.app')

@section('content')
    <section
        class="grid gap-4 overflow-hidden rounded-[2rem] border border-slate-200 bg-[#f1f4f6] p-6 md:grid-cols-[260px_minmax(0,1fr)] md:p-8">
        <aside class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Book Filter</p>
            <h2 class="mt-3 text-2xl font-bold tracking-tight text-[#002045]">Katalog Utama</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Area user dibuat seperti storefront publik, lebih visual dan
                fokus ke pencarian buku.</p>

            <div class="mt-6 rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-900">Pencarian Buku</p>
                <form method="GET" action="{{ route('books.index') }}" class="mt-3 space-y-3">
                    <input name="q" value="{{ $q ?? '' }}" placeholder="Cari judul atau penulis..."
                        class="w-full rounded-full border-slate-200 bg-white px-4 py-3 text-sm" />
                    <button
                        class="w-full rounded-full bg-[#1a365d] px-4 py-3 text-sm font-semibold text-white hover:bg-[#002045]">Cari
                        Buku</button>
                </form>
            </div>

            <div class="mt-6 space-y-2 text-sm text-slate-600">
                <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                    <span>Koleksi</span>
                    <span class="font-semibold text-slate-900">{{ $books->total() }}</span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                    <span>Status</span>
                    <span class="font-semibold text-emerald-600">Ready</span>
                </div>
            </div>
        </aside>

        <div class="space-y-6">
            <div
                class="grid gap-4 overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white md:grid-cols-[1.4fr_0.9fr]">
                <div class="relative overflow-hidden bg-[#1a365d] p-8 text-white">
                    <div class="absolute right-0 top-0 h-44 w-44 rounded-full bg-blue-300/20 blur-3xl"></div>
                    <p
                        class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-blue-100">
                        Rilis Pilihan</p>
                    <h1 class="mt-5 max-w-xl text-4xl font-bold leading-tight">Eksplorasi dunia buku dengan nuansa akademik
                        modern</h1>
                    <p class="mt-4 max-w-xl text-sm leading-7 text-blue-100">Tampilan user dibedakan dari admin: lebih
                        ringan, editorial, dan berorientasi belanja.</p>
                </div>
                <div class="flex flex-col justify-between bg-[linear-gradient(180deg,#f8fafc_0%,#e2e8f0_100%)] p-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Highlight</p>
                        <h3 class="mt-3 text-2xl font-bold text-slate-900">Belanja cepat, checkout sederhana</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Tambahkan buku ke cart lalu gunakan payment on
                            delivery sesuai kebutuhan tugas.</p>
                    </div>
                    <a href="{{ route('cart.index') }}"
                        class="mt-6 inline-flex w-fit rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Lihat
                        Keranjang</a>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Storefront</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Katalog Buku</h2>
                </div>
                <p class="text-sm text-slate-500">Halaman user tetap sederhana, tapi visualnya sekarang berbeda jelas dari
                    panel admin.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($books as $book)
                    <article
                        class="group overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                        <div
                            class="relative mb-4 aspect-[4/5] overflow-hidden rounded-[1.25rem] bg-[linear-gradient(180deg,#dbeafe_0%,#eff6ff_100%)]">
                            @if ($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-slate-950/30 via-transparent to-transparent">
                                </div>
                            @else
                                <div
                                    class="absolute inset-0 flex items-center justify-center text-6xl font-bold tracking-tight text-[#1a365d]/15">
                                    {{ strtoupper(substr($book->title, 0, 1)) }}
                                </div>
                            @endif
                            <div
                                class="absolute left-4 top-4 rounded-full bg-white/80 px-3 py-1 text-xs font-semibold text-slate-700 backdrop-blur">
                                {{ $book->category->name ?? 'Book' }}
                            </div>
                        </div>
                        <div class="flex min-h-[168px] flex-col">
                            <h3
                                class="text-lg font-bold leading-tight text-slate-900 transition group-hover:text-[#1a365d]">
                                {{ $book->title }}</h3>
                            <p class="mt-2 text-sm text-slate-500">{{ $book->author ?: 'Penulis belum diisi' }}</p>
                            <p class="mt-3 text-sm leading-6 text-slate-600">
                                {{ \Illuminate\Support\Str::limit($book->description ?: 'Buku demo untuk kebutuhan tugas BookStore Laravel.', 88) }}
                            </p>
                            <div class="mt-auto flex items-center justify-between pt-5">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Harga</p>
                                    <p class="text-lg font-bold text-[#1a365d]">Rp
                                        {{ number_format($book->price, 0, ',', '.') }}</p>
                                    <p class="mt-1 text-xs font-medium text-slate-500">Stok: {{ $book->stock }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('books.show', $book) }}"
                                        class="rounded-full border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Detail</a>
                                    <form method="POST" action="{{ route('cart.add', $book) }}">
                                        @csrf
                                        @if ($book->stock > 0)
                                            <button
                                                class="rounded-full bg-[#1a365d] px-4 py-2 text-sm font-semibold text-white hover:bg-[#002045]">Add</button>
                                        @else
                                            <button type="button"
                                                class="cursor-not-allowed rounded-full bg-slate-300 px-4 py-2 text-sm font-semibold text-white">Habis</button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <div class="mt-6">
        {{ $books->links() }}
    </div>
@endsection
