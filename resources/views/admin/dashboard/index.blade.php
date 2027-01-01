@extends('layouts.admin', ['title' => 'Beranda'])

@section('content')
@php
    $work = [
        ['Akun menunggu persetujuan', $stats['pending_accounts'], route('admin.users.pending'), false],
        ['Pengajuan pinjam baru', $stats['pending_loans'], route('admin.loan_requests.index', ['status' => 'pending']), false],
        ['Pinjaman terlambat', $stats['overdue_loans'], route('admin.loan_requests.index', ['status' => 'overdue']), true],
    ];
@endphp
<h2 class="text-base">Perlu dikerjakan</h2>
<ul class="panel mt-2 grid divide-y divide-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
    @foreach($work as [$label, $count, $url, $urgent])
        <li><a href="{{ $url }}" class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-paper">
            <span class="text-sm font-medium">{{ $label }}</span>
            <span @class(['font-display text-2xl font-bold', 'text-muted' => $count === 0, 'text-cloth-red' => $count > 0 && $urgent, 'text-stamp' => $count > 0 && ! $urgent])>{{ $count }}</span>
        </a></li>
    @endforeach
</ul>
<p class="mt-3 text-sm text-muted">Koleksi berisi {{ $stats['books'] }} judul dalam {{ $stats['categories'] }} kategori, dengan {{ $stats['users'] }} anggota dan {{ $stats['active_loans'] }} pinjaman aktif.</p>
<div class="mt-5 grid gap-3 lg:grid-cols-[3fr_2fr]">
    <x-column-chart :points="$trend" title="Buku dipinjam, 12 bulan terakhir" />
    <x-bar-chart :rows="$byCategory" title="Kategori yang dipinjam, 12 bulan terakhir" />
</div>
<div class="mt-6 mb-2 flex items-baseline justify-between"><h2 class="text-base">Peminjaman terbaru</h2><a href="{{ route('admin.loan_requests.index') }}" class="link text-sm">Lihat semua</a></div>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Kode</th><th>Anggota</th><th>Buku</th><th>Batas kembali</th><th>Status</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($latestBorrowings as $item)
            <tr>
                <td><a href="{{ route('admin.loan_requests.show', $item) }}" class="link whitespace-nowrap">{{ $item->transaction_code }}</a></td>
                <td data-label="Anggota" class="whitespace-nowrap">{{ $item->user?->name }}</td>
                <td data-label="Buku" class="min-w-48">{{ $item->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') }}</td>
                <td data-label="Batas kembali" class="whitespace-nowrap">{{ $item->return_date?->format('d-m-Y') }}</td>
                <td data-label="Status"><x-loan-status :loan="$item" /></td>
                <td><div class="flex justify-end gap-2"><x-admin-loan-actions :loan="$item" /></div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Belum ada peminjaman.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
