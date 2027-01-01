@extends('layouts.guest', ['title' => 'Kategori'])

@section('content')
<h1 class="text-3xl">Kategori</h1>
<ul class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
    @forelse($categories as $category)
        @php([$base, , , $text] = \App\Support\CoverArt::palette($category->id))
        <li>
            <a href="{{ route('landing.books', ['category_id' => $category->id]) }}" style="background: {{ $base }}; color: {{ $text }}" class="group relative block h-28 overflow-hidden rounded-xl p-4 sm:h-32">
                <svg viewBox="0 70 120 90" class="absolute right-0 bottom-0 h-3/5" aria-hidden="true">@foreach(\App\Support\CoverArt::shapes($category->name, $category->id) as $shape)<path d="{{ $shape['path'] }}" fill="{{ $shape['color'] }}" />@endforeach</svg>
                <span class="relative block font-display text-2xl leading-tight font-bold group-hover:underline">{{ $category->name }}</span>
                <span class="relative block text-sm font-medium">{{ $category->books_count }} buku</span>
            </a>
        </li>
    @empty
        <li class="text-muted">Belum ada kategori.</li>
    @endforelse
</ul>
@endsection
