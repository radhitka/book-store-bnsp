@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Edit Buku</h1>
        <p class="mt-2 text-sm text-slate-500">Perbarui data buku sesuai kebutuhan.</p>
    </div>

    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data"
        class="space-y-4 rounded-2xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium">Judul Buku</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}"
                    class="w-full rounded-xl border-slate-200" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Kategori</label>
                <select name="category_id" class="w-full rounded-xl border-slate-200" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Penulis</label>
                <input type="text" name="author" value="{{ old('author', $book->author) }}"
                    class="w-full rounded-xl border-slate-200">
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Harga</label>
                <input type="number" name="price" value="{{ old('price', $book->price) }}"
                    class="w-full rounded-xl border-slate-200" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $book->stock) }}"
                    class="w-full rounded-xl border-slate-200" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium">Cover Buku</label>
                <input type="file" name="cover" accept="image/*"
                    class="w-full rounded-xl border-slate-200 bg-white file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-700">
                <p class="mt-2 text-xs text-slate-500">Kosongkan jika tidak ingin mengganti cover.</p>
                @if ($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                        class="mt-3 h-24 w-20 rounded-xl object-cover shadow-sm">
                @endif
            </div>
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full rounded-xl border-slate-200">{{ old('description', $book->description) }}</textarea>
        </div>
        <button class="rounded-xl bg-blue-600 px-4 py-2 text-white">Update</button>
    </form>
@endsection
