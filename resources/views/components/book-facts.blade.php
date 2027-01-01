@props(['book'])
<h1 class="text-3xl leading-none sm:text-4xl">{{ $book->title }}</h1>
<p class="mt-2 text-lg text-muted">{{ $book->author ?: 'Pengarang tidak dicatat' }}</p>
<p @class(['mt-3 font-semibold', 'text-brand-text' => $book->stock > 0, 'text-danger-text' => $book->stock < 1])>{{ $book->stock > 0 ? $book->stock.' buku tersedia' : 'Semua buku sedang dipinjam' }}</p>
<div class="mt-3">{{ $slot }}</div>
@if($book->description)<p class="mt-4 max-w-prose whitespace-pre-line leading-relaxed">{{ $book->description }}</p>@endif
<dl class="mt-4 grid max-w-lg grid-cols-[7rem_1fr] gap-y-1 border-t border-line pt-4 text-sm">
    @foreach(['Kode buku' => $book->code, 'Kategori' => $book->category?->name, 'Penerbit' => $book->publisher, 'Tahun' => $book->year] as $label => $value)
        @if($value)<dt class="text-muted">{{ $label }}</dt><dd class="font-medium">{{ $value }}</dd>@endif
    @endforeach
</dl>
