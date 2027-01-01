@extends('layouts.user', ['title' => 'Detail Buku'])

@section('content')
<div class="card">
    <div class="card-body">
        <h4>{{ $book->title }}</h4>
        <p class="mb-1">Kode: {{ $book->code ?: '-' }}</p>
        <p class="mb-1">Pengarang: {{ $book->author ?: '-' }}</p>
        <p class="mb-1">Kategori: {{ $book->category?->name ?: '-' }}</p>
        <p class="mb-1">Stok: {{ $book->stock }}</p>
        <p class="mb-3">Deskripsi: {{ $book->description ?: '-' }}</p>

        <div class="d-flex gap-2">
            <a href="{{ route('user.books.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            <a href="{{ route('user.loans.create', ['book_id' => $book->id]) }}" class="btn btn-primary {{ $book->stock < 1 ? 'disabled' : '' }}">
                <i class="bi bi-journal-arrow-up me-1"></i>{{ $book->stock < 1 ? 'Stok Habis' : 'Pinjam Buku Ini' }}
            </a>
        </div>
    </div>
</div>

@if($canReview)
<form method="POST" action="{{ route('user.books.review', $book) }}" class="card card-body mt-4">
    @csrf
    <h5 class="fw-bold">{{ $ownReview ? 'Ubah ulasan Anda' : 'Beri ulasan' }}</h5>
    <div class="mb-3">
        <label class="form-label" for="rating">Nilai</label>
        <select id="rating" name="rating" class="form-select" style="max-width: 14rem;" required>
            @foreach([5 => 'Sangat bagus', 4 => 'Bagus', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Buruk'] as $value => $label)
                <option value="{{ $value }}" @selected((int) old('rating', $ownReview?->rating ?? 5) === $value)>{{ $value }} · {{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="review">Ulasan (opsional)</label>
        <textarea id="review" name="review" rows="3" maxlength="1000" class="form-control">{{ old('review', $ownReview?->review) }}</textarea>
    </div>
    <div><button class="btn btn-primary">Simpan ulasan</button></div>
</form>
@endif

<x-book-reviews :book="$book" />
@endsection
