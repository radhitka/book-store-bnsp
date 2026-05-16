@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Tambah Buku</h1>
        <p class="mt-2 text-sm text-slate-500">Isi data buku dengan struktur yang rapi.</p>
    </div>

    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data"
        class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
        @csrf
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium">Judul Buku</label>
                <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-xl border-slate-200"
                    required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Kategori</label>
                <select name="category_id" class="w-full rounded-xl border-slate-200" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Penulis</label>
                <input type="text" name="author" value="{{ old('author') }}" class="w-full rounded-xl border-slate-200">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Harga</label>
                <input type="number" name="price" value="{{ old('price') }}" class="w-full rounded-xl border-slate-200"
                    required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 1) }}"
                    class="w-full rounded-xl border-slate-200" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Cover Buku</label>
                <input type="file" name="cover" accept="image/*"
                    class="w-full rounded-xl border-slate-200 bg-white file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-700">
                <p class="mt-2 text-xs text-slate-500">Format: JPG, PNG, atau WEBP. Maksimal 2MB.</p>
            </div>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full rounded-xl border-slate-200">{{ old('description') }}</textarea>
        </div>
        <button class="rounded-xl bg-blue-600 px-4 py-2 text-white">Simpan</button>
    </form>
@endsection
