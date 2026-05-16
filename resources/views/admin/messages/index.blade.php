@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Pesan Masuk</h1>
        <p class="mt-2 text-sm text-slate-500">Pesan dari halaman contact user.</p>
    </div>

    <div class="space-y-4">
        @forelse ($messages as $message)
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-lg font-semibold text-slate-900">{{ $message->subject }}</p>
                        <p class="text-sm text-slate-500">{{ $message->user->name ?? ($message->email ?? 'Pengunjung') }}</p>
                    </div>
                    <p class="text-sm text-slate-400">{{ $message->created_at->format('d M Y H:i') }}</p>
                </div>
                <p class="mt-4 text-sm leading-7 text-slate-600">{{ $message->message }}</p>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-6 text-sm text-slate-500 shadow-sm">Belum ada pesan.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $messages->links() }}</div>
@endsection
