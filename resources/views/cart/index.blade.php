@extends('layouts.app')

@section('content')
    <div class="mb-6 flex items-end justify-between border-b border-slate-200 pb-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Checkout</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">Keranjang Belanja</h2>
        </div>
        <p class="text-sm text-slate-500">Payment at Delivery tersedia saat checkout.</p>
    </div>
    @if (empty($cart))
        <div class="rounded-[1.75rem] border border-slate-200 bg-white p-8 text-center shadow-sm">
            <p class="text-lg font-semibold text-slate-900">Keranjang masih kosong</p>
            <p class="mt-2 text-sm text-slate-500">Tambahkan buku dari katalog lalu kembali ke halaman ini untuk checkout.
            </p>
            <a href="{{ route('books.index') }}"
                class="mt-5 inline-flex rounded-full bg-[#1a365d] px-5 py-3 text-sm font-semibold text-white hover:bg-[#002045]">Kembali
                ke katalog</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1.2fr_360px]">
            <div class="overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-sm">
                <table class="w-full">
                    <thead class="bg-slate-50 text-left text-sm text-slate-600">
                        <tr>
                            <th class="px-5 py-4">Cover</th>
                            <th class="px-5 py-4">Title</th>
                            <th class="px-5 py-4">Qty</th>
                            <th class="px-5 py-4">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach ($cart as $item)
                            @php $total += $item['book']['price'] * $item['quantity']; @endphp
                            <tr class="border-t border-slate-100">
                                <td class="px-5 py-4">
                                    @if (!empty($item['book']['cover']))
                                        <img src="{{ asset('storage/' . $item['book']['cover']) }}"
                                            alt="{{ $item['book']['title'] }}"
                                            class="h-16 w-12 rounded-lg object-cover shadow-sm">
                                    @else
                                        <div
                                            class="flex h-16 w-12 items-center justify-center rounded-lg bg-slate-100 text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                                            No Cover</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-medium text-slate-900">{{ $item['book']['title'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $item['quantity'] }}</td>
                                <td class="px-5 py-4 font-semibold text-[#1a365d]">Rp
                                    {{ number_format($item['book']['price'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div
                class="rounded-[1.75rem] border border-slate-200 bg-[linear-gradient(180deg,#1a365d_0%,#0f172a_100%)] p-6 text-white shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-blue-200">Summary</p>
                <h3 class="mt-3 text-2xl font-bold">Total Belanja</h3>
                <p class="mt-4 text-4xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</p>
                <p class="mt-3 text-sm leading-7 text-blue-100">Checkout akan membuat pesanan baru dengan metode pembayaran
                    delivery.</p>
                <form method="POST" action="{{ route('cart.checkout') }}" class="mt-3">
                    @csrf
                    <button
                        class="mt-4 w-full rounded-full bg-white px-4 py-3 font-semibold text-[#1a365d] hover:bg-slate-100">Checkout
                        (Pay on Delivery)</button>
                </form>
            </div>
        </div>
    @endif
@endsection
