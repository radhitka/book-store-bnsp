@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded">
        <h2 class="text-2xl font-semibold">Contact Admin</h2>
        <form method="POST" action="{{ route('contact.store') }}" class="mt-4 space-y-3">
            @csrf
            <input name="subject" placeholder="Subject" class="w-full border rounded px-3 py-2" />
            <textarea name="message" placeholder="Message" class="w-full border rounded px-3 py-2"></textarea>
            <input name="email" placeholder="Your email (optional)" class="w-full border rounded px-3 py-2" />
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Send</button>
        </form>
    </div>
@endsection
