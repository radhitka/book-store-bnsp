@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Kelola Kategori</h1>
            <p class="mt-2 text-sm text-slate-500">Tambah, ubah, atau hapus data kategori.</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
        <form method="POST" action="{{ route('admin.categories.store') }}"
            class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Create</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Tambah kategori baru</h2>
            <input name="name" placeholder="Masukkan nama kategori"
                class="mt-5 w-full rounded-2xl border-slate-200 px-4 py-3" />
            <button class="mt-4 rounded-full bg-slate-900 px-4 py-3 text-white">Tambah Kategori</button>
        </form>

        <div class="overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama Kategori</th>
                        <th class="px-4 py-3">Edit Nama</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-4 py-4 font-medium text-slate-900">{{ $category->name }}</td>
                            <td class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.categories.update', $category) }}"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input name="name" value="{{ old('name', $category->name) }}"
                                        class="w-full rounded-xl border-slate-200 px-3 py-2" />
                                    <button
                                        class="rounded-lg border border-slate-200 px-3 py-2 font-medium text-slate-700">Edit</button>
                                </form>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg bg-rose-600 px-3 py-2 text-white">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-slate-500">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
