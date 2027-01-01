@props(['book', 'saved', 'wait'])
<div class="flex flex-wrap gap-2">
    @if($book->stock > 0)
        <a href="{{ route('user.loans.create', ['book_id' => $book->id]) }}" class="btn btn-primary">Pinjam buku ini</a>
    @elseif($wait && ! $wait->notified_at)
        <form method="POST" action="{{ route('user.books.leave', $book) }}">@csrf @method('DELETE')<button class="btn">Keluar dari antrean</button></form>
    @else
        <form method="POST" action="{{ route('user.books.wait', $book) }}">@csrf<button class="btn btn-primary"><i class="bi bi-bell" aria-hidden="true"></i>Kabari saat tersedia</button></form>
    @endif
    @if($book->pdf)<a href="{{ route('books.pdf', $book) }}" target="_blank" rel="noopener" class="btn"><i class="bi bi-file-earmark-text" aria-hidden="true"></i>Baca PDF</a>@endif
    <form method="POST" action="{{ route($saved ? 'user.books.unsave' : 'user.books.save', $book) }}">@csrf @if($saved) @method('DELETE') @endif<button class="btn"><i class="bi bi-bookmark{{ $saved ? '-fill text-brand-text' : '' }}" aria-hidden="true"></i>{{ $saved ? 'Hapus dari tersimpan' : 'Simpan' }}</button></form>
</div>
@if($wait && ! $wait->notified_at && $book->stock < 1)<p class="mt-2 text-sm text-muted">Anda urutan ke-{{ $wait->position() }} di antrean. Kami kabari saat bukunya tersedia.</p>@endif
