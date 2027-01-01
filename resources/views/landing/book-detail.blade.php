@extends('layouts.guest', ['title' => $book->title])

@section('content')
<a href="{{ route('landing.books') }}" class="link">Semua buku</a>
<div class="mt-4 grid gap-4 grid-cols-[6.5rem_1fr] sm:grid-cols-[10rem_1fr] sm:gap-7">
    <x-book-cover :book="$book" />
    <div>
        <x-book-facts :book="$book">
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary">{{ $book->pdf ? 'Masuk untuk meminjam atau membaca PDF' : 'Masuk untuk meminjam' }}</a>
            @elseif(auth()->user()->role === 'user' && $book->stock > 0)
                <a href="{{ route('user.loans.create', ['book_id' => $book->id]) }}" class="btn btn-primary">Pinjam buku ini</a>
            @endguest
        </x-book-facts>
    </div>
</div>

<x-book-reviews :book="$book" class="mt-5" />

@if($relatedBooks->isNotEmpty())
    <h2 class="mt-5 text-xl">Buku lain di rak yang sama</h2>
    <div class="mt-5 grid grid-cols-3 gap-x-3 gap-y-4 sm:grid-cols-5 lg:grid-cols-8">
        @foreach($relatedBooks as $item)
            <x-book-tile :book="$item" :href="route('landing.books.show', $item)" />
        @endforeach
    </div>
@endif
@endsection
