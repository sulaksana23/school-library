@extends('layouts.admin', ['title' => 'Beranda'])

@section('content')
@php
    $work = [
        ['Akun menunggu persetujuan', $stats['pending_accounts'], route('admin.users.pending'), false, 'bi-person-check-fill'],
        ['Pengajuan pinjam baru', $stats['pending_loans'], route('admin.loan_requests.index', ['status' => 'pending']), false, 'bi-journal-plus'],
        ['Pinjaman terlambat', $stats['overdue_loans'], route('admin.loan_requests.index', ['status' => 'overdue']), true, 'bi-alarm-fill'],
    ];
@endphp
<div class="grid items-start gap-3 lg:grid-cols-[minmax(0,1fr)_16rem]">
    <section class="lg:col-start-2 lg:row-start-1">
        <h2 class="sr-only">Perlu dikerjakan</h2>
        <ul class="grid grid-cols-3 gap-2 lg:grid-cols-1">
            @foreach($work as [$label, $count, $url, $urgent, $icon])
                <li><a href="{{ $url }}" @class(['flex h-full flex-col justify-between gap-1 rounded-xl p-3 lg:flex-row lg:items-center lg:gap-2.5 lg:px-4 lg:py-2', 'bg-surface text-muted hover:text-ink' => $count === 0, 'bg-danger text-white' => $count > 0 && $urgent, 'bg-due text-[#2a1c00]' => $count > 0 && ! $urgent])>
                    <i class="bi {{ $icon }} text-lg leading-none" aria-hidden="true"></i>
                    <span class="text-sm leading-tight font-medium lg:flex-1">{{ $label }}</span>
                    <span class="font-display text-2xl leading-none font-bold">{{ $count }}</span>
                </a></li>
            @endforeach
        </ul>
        <dl class="mt-3 hidden grid-cols-2 gap-x-4 gap-y-3 px-1 lg:grid">
            @foreach([['Judul buku', $stats['books'], 'bi-book'], ['Kategori', $stats['categories'], 'bi-grid'], ['Anggota', $stats['users'], 'bi-people'], ['Pinjaman aktif', $stats['active_loans'], 'bi-arrow-left-right']] as [$label, $value, $icon])
                <div><dt class="text-sm text-muted"><i class="bi {{ $icon }} mr-1.5" aria-hidden="true"></i>{{ $label }}</dt><dd class="font-display text-xl font-bold">{{ $value }}</dd></div>
            @endforeach
        </dl>
    </section>
    <x-column-chart :points="$trend" title="Buku dipinjam, 12 bulan terakhir" height="h-32 lg:h-40" class="h-full" />
</div>
<div class="mt-3 grid items-start gap-3 lg:grid-cols-[16rem_minmax(0,1fr)]">
    <x-bar-chart :rows="$byCategory" title="Per kategori" />
    <div class="panel min-w-0">
        <div class="flex items-baseline justify-between px-4 pt-4 pb-1"><h2 class="text-base">Peminjaman terbaru</h2><a href="{{ route('admin.loan_requests.index') }}" class="link text-sm">Lihat semua</a></div>
        <ul class="divide-y divide-line">
            @forelse($latestBorrowings as $item)
                <li class="flex flex-wrap items-center gap-x-3 gap-y-1 px-4 py-1.5 text-sm">
                    <p class="min-w-0 flex-1 basis-52 truncate"><a href="{{ route('admin.loan_requests.show', $item) }}" class="font-semibold hover:underline">{{ $item->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') ?: $item->transaction_code }}</a> <span class="ml-1 text-muted">{{ $item->user?->name }}</span></p>
                    <span class="text-muted tabular-nums">{{ $item->return_date?->format('d-m-Y') }}</span>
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
