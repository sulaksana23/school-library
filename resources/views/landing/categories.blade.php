@extends('layouts.guest', ['title' => 'Kategori'])

@section('content')
<h1 class="text-2xl">Kategori</h1>
<ul class="mt-6 grid gap-3 sm:grid-cols-2">
    @forelse($categories as $category)
        <li>
            <a href="{{ route('landing.books', ['category_id' => $category->id]) }}" class="group flex h-full overflow-hidden rounded-md border border-line bg-white hover:border-ink/40">
                <span class="{{ \App\Support\BookCloth::color($category->id) }} w-5 shrink-0" aria-hidden="true"></span>
                <span class="flex flex-1 items-baseline justify-between gap-4 p-5">
                    <span>
                        <span class="block font-display text-xl font-bold group-hover:underline">{{ $category->name }}</span>
                        @if($category->description)<span class="mt-1 block text-muted">{{ $category->description }}</span>@endif
                    </span>
                    <span class="shrink-0 font-semibold">{{ $category->books_count }} buku</span>
                </span>
            </a>
        </li>
    @empty
        <li class="text-muted">Belum ada kategori.</li>
    @endforelse
</ul>
@endsection
