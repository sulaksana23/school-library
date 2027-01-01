@extends('layouts.user', ['title' => $book->title])

@section('content')
<a href="{{ route('user.books.index') }}" class="link">Semua buku</a>
<div class="mt-4 grid gap-6 sm:grid-cols-[14rem_1fr] sm:gap-10">
    <x-book-cover :book="$book" class="max-w-44 sm:max-w-none" />
    <div>
        <x-book-facts :book="$book">
            <x-book-actions :book="$book" :saved="$saved" :wait="$wait" />
        </x-book-facts>
    </div>
</div>

@if($canReview)
    <form method="POST" action="{{ route('user.books.review', $book) }}" class="panel mt-6 max-w-2xl space-y-4 p-5">
        @csrf
        <h2 class="text-xl">{{ $ownReview ? 'Ubah ulasan Anda' : 'Beri ulasan' }}</h2>
        <div>
            <label class="label" for="rating">Nilai</label>
            <select id="rating" name="rating" class="field sm:w-56" required>
                @foreach([5 => 'Sangat bagus', 4 => 'Bagus', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Buruk'] as $value => $label)
                    <option value="{{ $value }}" @selected((int) old('rating', $ownReview?->rating ?? 5) === $value)>{{ $value }}, {{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div><label class="label" for="review">Ulasan (boleh kosong)</label><textarea id="review" name="review" rows="3" maxlength="1000" class="field">{{ old('review', $ownReview?->review) }}</textarea></div>
        <button class="btn btn-primary">Simpan ulasan</button>
    </form>
@endif

<x-book-reviews :book="$book" class="mt-8" />
@endsection
