@props(['book'])
<section {{ $attributes }}>
    <h2 class="text-xl">Ulasan anggota</h2>
    @if($book->ratings->isNotEmpty())
        <p class="mt-1 text-muted">{{ number_format($book->ratings->avg('rating'), 1, ',') }} dari 5, dari {{ $book->ratings->count() }} ulasan</p>
    @endif
    <ul class="mt-4 divide-y divide-line border-y border-line">
        @forelse($book->ratings->sortByDesc('updated_at')->take(10) as $rating)
            <li class="py-4">
                {{-- Nama depan saja, karena halaman ini bisa dibuka siapa pun. --}}
                <strong>{{ Str::before($rating->member?->name ?? 'Anggota', ' ') }}</strong>
                <span class="ml-2 text-due" role="img" aria-label="{{ $rating->rating }} dari 5 bintang">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $rating->rating ? '-fill' : '' }}"></i>@endfor</span>
                @if($rating->review)<p class="mt-1 max-w-prose whitespace-pre-line">{{ $rating->review }}</p>@endif
            </li>
        @empty
            <li class="py-4 text-muted">Belum ada ulasan. Anggota bisa menulisnya setelah mengembalikan buku ini.</li>
        @endforelse
    </ul>
</section>
