@extends('layouts.user', ['title' => 'Ajukan Peminjaman'])

@section('content')
@if($blockedReason)
    <div class="alert alert-warning">{{ $blockedReason }}</div>
@endif
<div class="card card-body mb-3">
    <p class="mb-0">Anda bisa mengajukan <strong>{{ $remaining }} buku</strong> lagi. Masa pinjam {{ config('library.loan_days') }} hari, dihitung sejak buku Anda terima.
    @if(config('library.fine_per_day') > 0) Denda terlambat Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }} per buku per hari. @endif</p>
</div>

<form method="POST" action="{{ route('user.loans.store') }}" class="card card-body">
    @csrf
    <h6 class="mb-3">Pilih Buku yang Ingin Dipinjam</h6>
    <div class="row g-2 mb-3">
        @foreach($availableBooks as $book)
            <div class="col-md-6">
                <label class="border rounded p-2 w-100 d-flex align-items-start gap-2">
                    <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" class="form-check-input mt-1"
                        @checked((int)$selectedBookId === $book->id || in_array($book->id, old('book_ids', []), true))>
                    <span>
                        <strong>{{ $book->title }}</strong><br>
                        <small class="text-muted">Kode: {{ $book->code }} | Stok: {{ $book->stock }}</small>
                    </span>
                </label>
            </div>
        @endforeach
    </div>
    <div class="mb-3">
        <label class="form-label">Catatan</label>
        <textarea name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
    </div>
    <button class="btn btn-primary" @disabled($blockedReason !== null || $remaining === 0)>Kirim Pengajuan</button>
</form>
@endsection
