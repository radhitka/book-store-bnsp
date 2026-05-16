@extends('layouts.app')

@section('content')
    <div class="text-center py-12">
        <h1 class="text-3xl font-bold">Welcome to BookStore</h1>
        <p class="text-gray-600 mt-2">Discover your next favorite book.</p>
    </div>
    @include('books.index')
@endsection
