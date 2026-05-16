@extends('layouts.app')

@section('content')
    @php
        $statusClasses = [
            'pending' => 'bg-amber-50 text-amber-700',
            'confirmed' => 'bg-sky-50 text-sky-700',
            'paid' => 'bg-blue-50 text-blue-700',
            'shipped' => 'bg-violet-50 text-violet-700',
            'completed' => 'bg-emerald-50 text-emerald-700',
            'cancelled' => 'bg-rose-50 text-rose-700',
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-3 border-b border-slate-200 pb-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Order History</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Daftar Pesanan Saya</h1>
        </div>
        <p class="max-w-2xl text-sm leading-7 text-slate-500">Halaman ini menampilkan seluruh pesanan yang pernah Anda buat,
            lengkap dengan item buku, cover, status, dan total pembayaran.</p>
    </div>

    <div class="space-y-5">
        @forelse ($orders as $order)
            @php
                $statusClass = $statusClasses[$order->status] ?? 'bg-slate-100 text-slate-700';
            @endphp
            <div class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-lg font-bold text-slate-900">Pesanan #{{ $order->id }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-sm">
                        <div class="rounded-2xl bg-slate-50 px-4 py-3 text-right">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Pembayaran</p>
                            <p class="mt-1 font-semibold capitalize text-slate-900">
                                {{ str_replace('_', ' ', $order->payment_method) }}</p>
                        </div>
                        <div class="rounded-2xl px-4 py-3 text-right {{ $statusClass }}">
                            <p class="text-xs uppercase tracking-[0.2em] opacity-80">Status</p>
                            <p class="mt-1 font-semibold capitalize">{{ $order->status }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 space-y-3">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 px-4 py-4">
                            <div class="flex items-center gap-3">
                                @if ($item->book && $item->book->cover)
                                    <img src="{{ asset('storage/' . $item->book->cover) }}" alt="{{ $item->book->title }}"
                                        class="h-16 w-12 rounded-lg object-cover shadow-sm">
                                @else
                                    <div
                                        class="flex h-16 w-12 items-center justify-center rounded-lg bg-slate-200 text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                                        No Cover</div>
                                @endif
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $item->book->title ?? 'Book' }}</p>
                                    <p class="text-sm text-slate-500">Jumlah: {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-[#1a365d]">Rp
                                {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                    <p class="text-sm text-slate-500">Total pembayaran pesanan ini</p>
                    <p class="text-xl font-bold text-slate-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                </div>
            </div>
        @empty
            <div class="rounded-[1.75rem] border border-slate-200 bg-white p-8 text-center shadow-sm">
                <p class="text-lg font-semibold text-slate-900">Belum ada pesanan</p>
                <p class="mt-2 text-sm text-slate-500">Pesanan yang sudah pernah dibuat akan muncul di halaman ini.</p>
                <a href="{{ route('books.index') }}"
                    class="mt-5 inline-flex rounded-full bg-[#1a365d] px-5 py-3 text-sm font-semibold text-white hover:bg-[#002045]">Mulai
                    belanja</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection
