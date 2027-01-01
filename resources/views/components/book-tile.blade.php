@props(['book', 'href', 'note' => null])
<a href="{{ $href }}" class="group block">
    <x-book-cover :book="$book" class="transition-shadow group-hover:shadow-lg" />
    <span class="mt-2 block text-sm leading-snug font-semibold group-hover:underline">{{ $book->title }}</span>
    <span class="block text-sm text-muted">{{ $book->author ?: 'Pengarang tidak dicatat' }}</span>
    @if($book->ratings_avg_rating)
        <span class="block text-sm"><i class="bi bi-star-fill mr-1 text-due" aria-hidden="true"></i>{{ number_format($book->ratings_avg_rating, 1, ',') }} dari 5</span>
    @endif
    <span @class(['block text-sm font-semibold', 'text-cloth-green' => $book->stock > 0 && ! $note, 'text-cloth-red' => $book->stock < 1 && ! $note, 'text-stamp' => $note])>
        {{ $note ?? ($book->stock > 0 ? $book->stock.' tersedia' : 'Sedang habis') }}
    </span>
</a>
