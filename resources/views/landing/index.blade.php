@extends('layouts.guest', ['title' => 'Cari buku'])

@php($browsing = $search === '' && $categoryId < 1 && $books->onFirstPage())

@if($browsing)
@section('hero')
<section class="overflow-hidden border-b border-line bg-white">
    <div class="mx-auto max-w-6xl px-4 pt-8 sm:px-6">
        <h1 class="max-w-xl text-3xl leading-tight sm:text-4xl">Mau baca apa hari ini?</h1>
        <p class="mt-2 max-w-xl text-muted">Cari bukunya di sini, ajukan pinjaman, lalu ambil di perpustakaan sekolah.</p>
        <x-book-search :action="route('home')" :search="$search" :category-id="$categoryId" :categories="$categories" class="mt-4 max-w-3xl" />

        @if($books->isNotEmpty())
            {{-- Urutannya diacak tetap supaya warna kategori berselang-seling. Punggung buku mengulang katalog di bawahnya, jadi tidak perlu dibaca dua kali oleh pembaca layar. --}}
            <div aria-hidden="true" class="mt-6 flex items-end gap-1 pt-4">
                @foreach($books->getCollection()->sortBy(fn ($book) => $book->id * 7 % 12)->values() as $book)
                    <a href="{{ route('landing.books.show', $book) }}" tabindex="-1" title="{{ $book->title }}"
                        class="spine {{ \App\Support\BookCloth::color($book->category_id) }} {{ \App\Support\BookCloth::height($book) }} {{ $loop->index > 5 ? 'hidden md:flex' : 'flex' }} {{ ['flex-4', 'flex-3', 'flex-5'][$loop->index % 3] }} min-w-0 items-center justify-between rounded-t-sm pt-3 pb-2 text-white [writing-mode:vertical-rl]">
                        <span class="truncate font-display text-sm font-bold">{{ $book->title }}</span>
                        <span class="shrink-0 rounded-sm bg-white px-1 py-1 text-[0.6875rem] font-semibold text-ink [writing-mode:horizontal-tb]">{{ Str::afterLast($book->code, '-') }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    <div class="h-2 bg-ink"></div>
</section>
@endsection
@endif

@section('content')
@if($browsing)
    <h2 class="text-xl">Baru di rak</h2>
@else
    <h1 class="text-2xl">Cari buku</h1>
    <x-book-search :action="route('home')" :search="$search" :category-id="$categoryId" :categories="$categories" class="mt-4 max-w-3xl" />
@endif

<div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-4 lg:grid-cols-6">
    @forelse($books as $book)
        <x-book-tile :book="$book" :href="route('landing.books.show', $book)" />
    @empty
        <p class="col-span-full text-muted">Tidak ada buku yang cocok. Coba kata lain atau pilih semua kategori.</p>
    @endforelse
</div>
{{ $books->links() }}
@endsection
