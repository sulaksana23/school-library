@extends('layouts.user', ['title' => 'Buku'])

@section('content')
<h1 class="text-3xl">Cari buku</h1>
<x-book-search :action="route('user.books.index')" :search="$search" :category-id="$categoryId" class="mt-4" />
<x-category-tabs :action="route('user.books.index')" :search="$search" :category-id="$categoryId" :categories="$categories" class="mt-4" />
<div class="mt-5 grid grid-cols-3 gap-x-3 gap-y-4 sm:grid-cols-5 lg:grid-cols-8">
    @forelse($books as $book)
        <x-book-tile :book="$book" :href="route('user.books.show', $book)" :note="in_array($book->title, $activeTitles, true) ? 'Ada di pinjaman Anda' : null" />
    @empty
        <p class="col-span-full text-muted">Tidak ada buku yang cocok. Coba kata lain atau pilih semua kategori.</p>
    @endforelse
</div>
{{ $books->links() }}
@endsection
