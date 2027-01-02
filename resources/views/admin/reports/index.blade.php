@extends('layouts.admin', ['title' => 'Laporan'])

@section('content')
<form method="GET" class="print:hidden grid grid-cols-2 items-end gap-2 sm:flex sm:flex-wrap">
    <div class="min-w-0"><label class="label" for="from">Dari</label><input id="from" type="date" name="from" value="{{ $from }}" class="field min-w-0"></div>
    <div class="min-w-0"><label class="label" for="to">Sampai</label><input id="to" type="date" name="to" value="{{ $to }}" class="field min-w-0"></div>
    <div class="col-span-2 grid grid-cols-3 gap-2 sm:flex">
        <button class="btn btn-primary"><i class="bi bi-funnel" aria-hidden="true"></i>Tampilkan</button>
        <a href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}" class="btn"><i class="bi bi-download" aria-hidden="true"></i>CSV</a>
        <button type="button" class="btn" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i>Cetak</button>
    </div>
</form>
<dl class="panel mt-2.5 grid grid-cols-2 gap-px overflow-hidden bg-line lg:grid-cols-4">
    @foreach($stats as $label => $value)
        <div class="bg-surface px-3 py-1.5"><dt class="text-xs text-muted sm:text-sm">{{ $label }}</dt><dd class="font-display text-lg font-bold">{{ $value }}</dd></div>
    @endforeach
</dl>
<div class="mt-2.5 grid gap-2.5 md:grid-cols-2">
    <x-column-chart :points="$trend" title="Buku dipinjam" height="h-24 sm:h-28" class="md:col-span-2" />
    <x-bar-chart :rows="$popular" title="Buku paling sering dipinjam" />
    <x-bar-chart :rows="$byCategory" title="Kategori yang dipinjam" />
</div>
<div class="mt-2.5 grid items-start gap-2.5 2xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
<section class="min-w-0">
<h2 class="mb-1.5 text-base">Terlambat dan belum kembali</h2>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Anggota</th><th>Kontak</th><th>Buku</th><th>Batas kembali</th><th>Terlambat</th><th class="text-right">Denda</th></tr></thead>
        <tbody>
        @forelse($overdue as $loan)
            <tr>
                <td><a href="{{ route('admin.loan_requests.show', $loan) }}" class="link">{{ $loan->user?->name }}</a></td><td data-label="Kontak">{{ $loan->user?->phone ?: $loan->user?->email }}</td>
                <td data-label="Buku">{{ $loan->details->map(fn ($detail) => $detail->book?->title)->implode(', ') }}</td>
                <td data-label="Batas kembali" class="whitespace-nowrap">{{ $loan->return_date->format('d-m-Y') }}</td><td data-label="Terlambat" class="whitespace-nowrap">{{ $loan->lateDays() }} hari</td>
                <td data-label="Denda" class="text-right whitespace-nowrap">Rp {{ number_format($loan->currentFine(), 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Tidak ada buku yang terlambat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</section>
<section class="min-w-0">
<h2 class="mb-1.5 text-base">Denda yang belum dibayar</h2>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Kode</th><th>Anggota</th><th class="text-right">Denda</th></tr></thead>
        <tbody>
        @forelse($unpaid as $loan)
            <tr><td><a href="{{ route('admin.loan_requests.show', $loan) }}" class="link">{{ $loan->transaction_code }}</a></td><td data-label="Anggota">{{ $loan->user?->name }}</td><td data-label="Denda" class="text-right whitespace-nowrap">Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="3" class="text-muted">Semua denda sudah dibayar.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</section>
</div>
@endsection
