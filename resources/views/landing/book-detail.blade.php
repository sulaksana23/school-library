@extends('layouts.guest', ['title' => $book->title])

@section('content')
<a href="{{ route('landing.books') }}" class="link">Semua buku</a>
<div class="mt-4 grid gap-6 sm:grid-cols-[14rem_1fr] sm:gap-10">
    <x-book-cover :book="$book" class="max-w-44 sm:max-w-none" />
    <div>
        <x-book-facts :book="$book">
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk meminjam</a>
            @elseif(auth()->user()->role === 'user' && $book->stock > 0)
                <a href="{{ route('user.loans.create', ['book_id' => $book->id]) }}" class="btn btn-primary">Pinjam buku ini</a>
            @endguest
        </x-book-facts>
    </div>
</div>

<x-book-reviews :book="$book" class="mt-8" />

@if($relatedBooks->isNotEmpty())
    <h2 class="mt-8 text-xl">Buku lain di rak yang sama</h2>
    <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
        @foreach($relatedBooks as $item)
            <x-book-tile :book="$item" :href="route('landing.books.show', $item)" />
        @endforeach
    </div>
@endif
@endsection
