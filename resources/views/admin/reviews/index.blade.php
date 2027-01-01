@extends('layouts.admin', ['title' => 'Ulasan Buku'])

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Buku</th><th>Anggota</th><th>Nilai</th><th>Ulasan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->book?->title }}</td>
                    <td>{{ $review->member?->name }}</td>
                    <td>{{ $review->rating }}/5</td>
                    <td style="white-space: pre-line;">{{ $review->review ?: '-' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada ulasan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
