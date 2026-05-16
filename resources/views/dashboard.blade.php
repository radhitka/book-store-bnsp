<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    @php
        $statusClasses = [
            'pending' => 'bg-amber-100 text-amber-700',
            'confirmed' => 'bg-sky-100 text-sky-700',
            'paid' => 'bg-blue-100 text-blue-700',
            'shipped' => 'bg-violet-100 text-violet-700',
            'completed' => 'bg-emerald-100 text-emerald-700',
            'cancelled' => 'bg-rose-100 text-rose-700',
        ];
    @endphp

    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Status</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">Login berhasil</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Total Pesanan</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $orders->count() }}</p>
            </div>
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Aksi Cepat</p>
                <div class="mt-2 space-y-2">
                    <a href="{{ route('books.index') }}" class="block text-sm font-semibold text-blue-600">Belanja
                        buku</a>
                    <a href="{{ route('orders.index') }}" class="block text-sm font-semibold text-slate-700">Lihat semua
                        pesanan</a>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900">Riwayat Pesanan</h3>
            @forelse ($orders as $order)
                @php
                    $statusClass = $statusClasses[$order->status] ?? 'bg-slate-100 text-slate-700';
                @endphp
                <div class="mt-4 rounded-xl border border-slate-200 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-slate-900">Pesanan #{{ $order->id }}</p>
                            <p class="text-sm text-slate-500">{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-slate-500">Status</p>
                            <span
                                class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide {{ $statusClass }}">{{ $order->status }}</span>
                        </div>
                    </div>
                    <div class="mt-3 space-y-3 text-sm text-slate-600">
                        @foreach ($order->items as $item)
                            <div class="flex items-center justify-between gap-4 rounded-xl bg-slate-50 px-3 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($item->book && $item->book->cover)
                                        <img src="{{ asset('storage/' . $item->book->cover) }}"
                                            alt="{{ $item->book->title }}"
                                            class="h-14 w-11 rounded-lg object-cover shadow-sm">
                                    @else
                                        <div
                                            class="flex h-14 w-11 items-center justify-center rounded-lg bg-slate-200 text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                                            No Cover</div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $item->book->title ?? 'Book' }}</p>
                                        <p class="text-xs text-slate-500">Jumlah: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-[#1a365d]">Rp
                                    {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-3 text-right font-semibold text-slate-900">Total: Rp
                        {{ number_format($order->total, 0, ',', '.') }}</p>
                </div>
            @empty
                <p class="mt-4 text-sm text-slate-500">Belum ada pesanan.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
