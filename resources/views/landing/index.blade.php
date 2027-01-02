@extends('layouts.guest', ['title' => 'Cari buku'])

@php($browsing = $search === '' && $categoryId < 1 && $books->onFirstPage())

@if($browsing)
@section('hero')
<section class="overflow-hidden bg-hero text-white">
    <div class="mx-auto grid max-w-6xl grid-cols-1 items-end gap-x-12 gap-y-3 px-4 pt-3 sm:px-6 sm:pt-5 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
        <div class="pb-3 sm:pb-2 lg:pb-6">
            <h1 class="text-3xl leading-none sm:text-4xl">Mau baca apa hari ini?</h1>
            <p class="mt-2 max-w-md text-white/85">Cari bukunya di sini, ajukan pinjaman, lalu ambil di perpustakaan sekolah.</p>
            <x-book-search :action="route('home')" :search="$search" class="mt-3" />
        </div>
        @if($popular->isNotEmpty())
            <div class="hidden sm:block">
                <h2 class="text-base">Paling sering dipinjam</h2>
                {{-- Bagian bawah sampul sengaja terpotong, seperti buku yang tersimpan di rak. --}}
                <div class="mt-2 grid h-28 grid-cols-3 items-start gap-3 sm:h-32 sm:grid-cols-6 lg:h-32 lg:grid-cols-5">
                    @foreach($popular as $book)
                        <a href="{{ route('landing.books.show', $book) }}" aria-label="{{ $book->title }}" class="block transition-transform duration-200 hover:-translate-y-2 focus-visible:outline-due motion-reduce:transition-none {{ ['mt-4', 'mt-0', 'mt-9', 'mt-3', 'mt-7', 'mt-1'][$loop->index] }} {{ $loop->index > 2 ? 'hidden sm:block' : '' }} {{ $loop->index > 4 ? 'lg:hidden' : '' }}"><x-book-cover :book="$book" /></a>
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
<div class="mt-3 grid grid-cols-3 gap-x-2.5 gap-y-3 sm:grid-cols-5 lg:grid-cols-8">
    @forelse($books as $book)
        <x-book-tile :book="$book" :href="route('landing.books.show', $book)" />
    @empty
        <p class="col-span-full text-muted">Tidak ada buku yang cocok. Coba kata lain atau pilih semua kategori.</p>
    @endforelse
</div>
{{ $books->links() }}
@endsection
