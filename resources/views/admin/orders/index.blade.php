@extends('layouts.admin')

@section('content')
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

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Daftar Pesanan</h1>
        <p class="mt-2 text-sm text-slate-500">Monitor pesanan dari user yang berbeda-beda.</p>
    </div>

    <div class="space-y-4">
        @forelse ($orders as $order)
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-lg font-semibold text-slate-900">Order #{{ $order->id }}</p>
                        <p class="text-sm text-slate-500">{{ $order->user->name ?? 'Guest' }} •
                            {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-500">Pembayaran</p>
                        <p class="font-semibold capitalize text-slate-900">
                            {{ str_replace('_', ' ', $order->payment_method) }}</p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 text-sm text-slate-600">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between">
                            <span>{{ $item->book->title ?? 'Book' }} x{{ $item->quantity }}</span>
                            <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-4">
                    <div class="flex items-center gap-3">
                        @php
                            $statusClass = $statusClasses[$order->status] ?? 'bg-slate-100 text-slate-700';
                        @endphp
                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide {{ $statusClass }}">{{ $order->status }}</span>
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                            class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="rounded-xl border-slate-200 px-3 py-2 text-sm text-slate-700">
                                @foreach ($statusOptions as $status)
                                    <option value="{{ $status }}" @selected($order->status === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <button
                                class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700">Update</button>
                        </form>
                    </div>
                    <span class="text-lg font-bold text-slate-900">Rp
                        {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-6 text-sm text-slate-500 shadow-sm">Belum ada pesanan.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
