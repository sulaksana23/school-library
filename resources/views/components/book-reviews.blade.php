@props(['book'])
<div class="card mt-4">
    <div class="card-header">
        <i class="bi bi-star me-2"></i>Ulasan anggota
        @if($book->ratings->isNotEmpty())
            <span class="text-muted fw-normal">{{ number_format($book->ratings->avg('rating'), 1, ',') }} dari 5 · {{ $book->ratings->count() }} ulasan</span>
        @endif
    </div>
    <div class="card-body">
        @forelse($book->ratings->sortByDesc('updated_at')->take(10) as $rating)
            <div class="{{ $loop->last ? '' : 'border-bottom pb-3 mb-3' }}">
                {{-- Nama depan saja, karena halaman ini bisa dibuka siapa pun. --}}
                <strong>{{ Str::before($rating->member?->name ?? 'Anggota', ' ') }}</strong>
                <span class="text-warning" role="img" aria-label="{{ $rating->rating }} dari 5 bintang">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $rating->rating ? '-fill' : '' }}"></i>@endfor</span>
                @if($rating->review)<p class="mb-0 mt-1" style="white-space: pre-line;">{{ $rating->review }}</p>@endif
            </div>
        @empty
            <p class="text-muted mb-0">Belum ada ulasan.</p>
        @endforelse
    </div>
</div>
