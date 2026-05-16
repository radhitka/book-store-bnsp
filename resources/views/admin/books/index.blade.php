@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Kelola Buku</h1>
            <p class="mt-2 text-sm text-slate-500">Tambah, ubah, atau hapus data buku.</p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-white">Tambah Buku</a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Cover</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($books as $book)
                    <tr>
                        <td class="px-4 py-3">
                            @if ($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                    class="h-16 w-12 rounded-lg object-cover shadow-sm">
                            @else
                                <div
                                    class="flex h-16 w-12 items-center justify-center rounded-lg bg-slate-100 text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                                    No Cover</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $book->title }}</td>
                        <td class="px-4 py-3">{{ $book->category->name ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $book->stock }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.books.edit', $book) }}"
                                    class="rounded-lg border border-slate-200 px-3 py-1.5">Edit</a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg bg-rose-600 px-3 py-1.5 text-white">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
