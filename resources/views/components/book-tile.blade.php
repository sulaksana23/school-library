@props(['book', 'href', 'note' => null])
<a href="{{ $href }}" class="group block">
    <x-book-cover :book="$book" class="transition-transform duration-200 group-hover:-translate-y-1 motion-reduce:transition-none" />
    <span class="mt-1.5 block truncate text-sm leading-snug font-semibold group-hover:underline">{{ $book->title }}</span>
    <span class="block truncate text-sm text-muted">{{ $book->author ?: 'Pengarang tidak dicatat' }}</span>
    <span class="mt-0.5 flex flex-wrap gap-x-3 text-sm">
        <span @class(['font-semibold', 'text-brand-text' => $book->stock > 0 || $note, 'text-danger-text' => $book->stock < 1 && ! $note])>{{ $note ?? ($book->stock > 0 ? $book->stock.' tersedia' : 'Sedang habis') }}</span>
        @if($book->pdf)<span class="text-muted"><i class="bi bi-file-earmark-text mr-1" aria-hidden="true"></i>PDF</span>@endif
        @if($book->ratings_avg_rating)<span aria-label="Nilai {{ number_format($book->ratings_avg_rating, 1, ',') }} dari 5"><i class="bi bi-star-fill mr-1 text-xs text-due" aria-hidden="true"></i>{{ number_format($book->ratings_avg_rating, 1, ',') }}</span>@endif
    </span>
</a>
