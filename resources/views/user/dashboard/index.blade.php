@extends('layouts.user', ['title' => 'Dashboard User'])

@section('content')
@foreach($dueLoans as $loan)
    <div class="alert {{ $loan->lateDays() > 0 ? 'alert-danger' : 'alert-warning' }}">
        <strong>{{ $loan->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') }}</strong>
        @if($loan->lateDays() > 0)
            terlambat {{ $loan->lateDays() }} hari.
            @if($loan->currentFine() > 0) Denda sampai hari ini Rp {{ number_format($loan->currentFine(), 0, ',', '.') }}. @endif
        @else
            harus kembali paling lambat {{ $loan->return_date->format('d-m-Y') }}.
        @endif
        <a href="{{ route('user.loans.show', $loan) }}" class="alert-link">Lihat pinjaman</a>
    </div>
@endforeach
@if($unpaidFine > 0)
    <div class="alert alert-danger">Denda Anda Rp {{ number_format($unpaidFine, 0, ',', '.') }} belum dibayar. Bayar di perpustakaan supaya bisa meminjam lagi.</div>
@endif
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><small class="text-muted"><i class="bi bi-journal-check me-1"></i>Pinjaman Aktif</small><h4 class="fw-bold mt-1 mb-0">{{ $stats['active_loans'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><small class="text-muted"><i class="bi bi-send-check me-1"></i>Pengajuan Pending</small><h4 class="fw-bold mt-1 mb-0">{{ $stats['pending_requests'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><small class="text-muted"><i class="bi bi-check2-circle me-1"></i>Sudah Kembali</small><h4 class="fw-bold mt-1 mb-0">{{ $stats['returned_books'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card h-100"><div class="card-body"><small class="text-muted"><i class="bi bi-collection me-1"></i>Buku Tersedia</small><h4 class="fw-bold mt-1 mb-0">{{ $stats['available_books'] }}</h4></div></div></div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-clock-history me-2"></i>Riwayat Terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Kode</th><th>Jumlah Buku</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($latestBorrowings as $item)
                <tr>
                    <td>{{ $item->transaction_code }}</td>
                    <td>{{ $item->details->count() }}</td>
                    <td><x-loan-status :loan="$item" /></td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
