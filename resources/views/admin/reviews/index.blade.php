@extends('layouts.admin', ['title' => 'Ulasan'])

@section('content')
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Buku</th><th>Anggota</th><th>Nilai</th><th>Ulasan</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($reviews as $review)
            <tr>
                <td class="font-semibold">{{ $review->book?->title }}</td><td data-label="Anggota">{{ $review->member?->name }}</td><td data-label="Nilai" class="whitespace-nowrap">{{ $review->rating }} dari 5</td>
                <td data-label="Ulasan" class="md:min-w-56 whitespace-pre-line">{{ $review->review }}</td>
                <td><form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')" class="flex justify-end">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted">Belum ada ulasan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $reviews->links() }}
@endsection
