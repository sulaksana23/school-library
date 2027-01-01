@extends('layouts.admin', ['title' => 'Laporan'])

@section('content')
<form method="GET" class="d-flex flex-wrap align-items-end gap-2 mb-3">
    <div><label class="form-label" for="from">Dari</label><input id="from" type="date" name="from" value="{{ $from }}" class="form-control"></div>
    <div><label class="form-label" for="to">Sampai</label><input id="to" type="date" name="to" value="{{ $to }}" class="form-control"></div>
    <button class="btn btn-primary">Tampilkan</button>
    <a href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}" class="btn btn-outline-secondary">Unduh CSV</a>
</form>

<div class="row g-2 mb-3">
    @foreach($stats as $label => $value)
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">{{ $label }}</div><div class="fs-4 fw-bold">{{ $value }}</div></div></div></div>
    @endforeach
</div>

<div class="card mb-3">
    <div class="card-header">Buku paling sering dipinjam</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Judul</th><th>Pengarang</th><th class="text-end">Dipinjam</th></tr></thead>
            <tbody>
            @forelse($popular as $row)
                <tr><td>{{ $row->title }}</td><td>{{ $row->author ?: '-' }}</td><td class="text-end">{{ $row->total }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Tidak ada peminjaman pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Belum dikembalikan dan terlambat</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Anggota</th><th>Kontak</th><th>Buku</th><th>Batas kembali</th><th>Terlambat</th><th class="text-end">Denda</th></tr></thead>
            <tbody>
            @forelse($overdue as $loan)
                <tr>
                    <td><a href="{{ route('admin.loan_requests.show', $loan) }}">{{ $loan->user?->name }}</a></td>
                    <td>{{ $loan->user?->phone ?: $loan->user?->email }}</td>
                    <td>{{ $loan->details->map(fn ($detail) => $detail->book?->title)->implode(', ') }}</td>
                    <td>{{ $loan->return_date->format('d-m-Y') }}</td>
                    <td>{{ $loan->lateDays() }} hari</td>
                    <td class="text-end">Rp {{ number_format($loan->currentFine(), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Tidak ada buku yang terlambat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">Denda yang belum dibayar</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Kode</th><th>Anggota</th><th class="text-end">Denda</th></tr></thead>
            <tbody>
            @forelse($unpaid as $loan)
                <tr><td><a href="{{ route('admin.loan_requests.show', $loan) }}">{{ $loan->transaction_code }}</a></td><td>{{ $loan->user?->name }}</td><td class="text-end">Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Semua denda sudah dibayar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
