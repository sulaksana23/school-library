@extends('layouts.admin', ['title' => 'Beranda'])

@section('content')
@php
    $work = [
        ['Akun menunggu persetujuan', $stats['pending_accounts'], route('admin.users.pending'), false],
        ['Pengajuan pinjam baru', $stats['pending_loans'], route('admin.loan_requests.index', ['status' => 'pending']), false],
        ['Pinjaman terlambat', $stats['overdue_loans'], route('admin.loan_requests.index', ['status' => 'overdue']), true],
    ];
@endphp
<div class="grid items-start gap-3 lg:grid-cols-[minmax(0,1fr)_18rem]">
    <section class="lg:col-start-2 lg:row-start-1">
        <h2 class="sr-only">Perlu dikerjakan</h2>
        <ul class="grid grid-cols-3 gap-2 lg:grid-cols-1">
            @foreach($work as [$label, $count, $url, $urgent])
                <li><a href="{{ $url }}" @class(['flex h-full flex-col justify-between gap-1 rounded-xl p-3 lg:flex-row lg:items-center lg:px-4 lg:py-3.5', 'bg-surface text-muted hover:text-ink' => $count === 0, 'bg-danger text-white' => $count > 0 && $urgent, 'bg-due text-[#2a1c00]' => $count > 0 && ! $urgent])>
                    <span class="text-sm leading-tight font-medium">{{ $label }}</span>
                    <span class="font-display text-3xl leading-none font-bold">{{ $count }}</span>
                </a></li>
            @endforeach
        </ul>
        <dl class="mt-3 hidden grid-cols-2 gap-x-4 gap-y-3 px-1 lg:grid">
            @foreach(['Judul buku' => $stats['books'], 'Kategori' => $stats['categories'], 'Anggota' => $stats['users'], 'Pinjaman aktif' => $stats['active_loans']] as $label => $value)
                <div><dt class="text-sm text-muted">{{ $label }}</dt><dd class="font-display text-xl font-bold">{{ $value }}</dd></div>
            @endforeach
        </dl>
    </section>
    <x-column-chart :points="$trend" title="Buku dipinjam, 12 bulan terakhir" height="h-36 lg:h-50" class="h-full" />
</div>
<div class="mt-3 grid items-start gap-3 lg:grid-cols-[18rem_minmax(0,1fr)]">
    <x-bar-chart :rows="$byCategory" title="Per kategori" />
    <div class="panel min-w-0">
        <div class="flex items-baseline justify-between px-4 pt-4 pb-1"><h2 class="text-base">Peminjaman terbaru</h2><a href="{{ route('admin.loan_requests.index') }}" class="link text-sm">Lihat semua</a></div>
        <ul class="divide-y divide-line">
            @forelse($latestBorrowings as $item)
                <li class="flex flex-wrap items-center gap-x-3 gap-y-1.5 px-4 py-2.5 text-sm">
                    <div class="min-w-0 flex-1 basis-44"><a href="{{ route('admin.loan_requests.show', $item) }}" class="block truncate font-semibold hover:underline">{{ $item->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') ?: $item->transaction_code }}</a><span class="text-muted">{{ $item->user?->name }}, <span class="whitespace-nowrap">kembali {{ $item->return_date?->format('d-m-Y') }}</span></span></div>
                    <x-loan-status :loan="$item" />
                    <div class="flex gap-2 empty:hidden"><x-admin-loan-actions :loan="$item" /></div>
                </li>
            @empty
                <li class="px-4 py-4 text-muted">Belum ada peminjaman.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
