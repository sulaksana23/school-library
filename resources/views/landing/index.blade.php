@extends('layouts.guest', ['title' => 'Cari buku'])

@php($browsing = $search === '' && $categoryId < 1 && $books->onFirstPage())

@if($browsing)
@section('hero')
<section class="overflow-hidden bg-hero text-white">
    <div class="mx-auto grid max-w-6xl grid-cols-1 items-end gap-x-12 gap-y-8 px-4 pt-9 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
        <div class="lg:pb-12">
            <h1 class="text-4xl leading-none sm:text-5xl">Mau baca apa hari ini?</h1>
            <p class="mt-3 max-w-md text-lg text-white/85">Cari bukunya di sini, ajukan pinjaman, lalu ambil di perpustakaan sekolah.</p>
            <x-book-search :action="route('home')" :search="$search" class="mt-5" />
        </div>
        @if($popular->isNotEmpty())
            <div>
                <h2 class="text-base">Paling sering dipinjam</h2>
                {{-- Bagian bawah sampul sengaja terpotong, seperti buku yang tersimpan di rak. --}}
                <div class="mt-3 grid h-32 grid-cols-3 items-start gap-3 sm:h-44 sm:grid-cols-6 lg:h-40 lg:grid-cols-4">
                    @foreach($popular as $book)
                        <a href="{{ route('landing.books.show', $book) }}" aria-label="{{ $book->title }}" class="block transition-transform duration-200 hover:-translate-y-2 focus-visible:outline-due motion-reduce:transition-none {{ ['mt-6', 'mt-0', 'mt-9', 'mt-3', 'mt-7', 'mt-1'][$loop->index] }} {{ $loop->index > 2 ? 'hidden sm:block' : '' }} {{ $loop->index > 3 ? 'lg:hidden' : '' }}"><x-book-cover :book="$book" /></a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
@endif

@section('content')
@unless($browsing)
    <h1 class="text-3xl">Cari buku</h1>
    <x-book-search :action="route('home')" :search="$search" :category-id="$categoryId" class="mt-4" />
@endunless
<x-category-tabs :action="route('landing.books')" :search="$search" :category-id="$categoryId" :categories="$categories" @class(['mt-4' => ! $browsing]) />
<div class="mt-5 grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-4 lg:grid-cols-6">
    @forelse($books as $book)
        <x-book-tile :book="$book" :href="route('landing.books.show', $book)" />
    @empty
        <p class="col-span-full text-muted">Tidak ada buku yang cocok. Coba kata lain atau pilih semua kategori.</p>
    @endforelse
</div>
{{ $books->links() }}
@endsection
