@extends('layouts.user', ['title' => 'Beranda'])

@section('content')
@if($unpaidFine > 0)
    <p role="alert" class="mb-6 rounded-lg bg-danger px-4 py-3 font-medium text-white">Denda Anda Rp {{ number_format($unpaidFine, 0, ',', '.') }} belum dibayar. Bayar di perpustakaan supaya bisa meminjam lagi.</p>
@endif

@foreach($availableWaits as $wait)
    <p role="status" class="mb-3 flex flex-wrap items-center justify-between gap-2 rounded-lg bg-tint px-4 py-2.5"><span><strong>{{ $wait->book->title }}</strong> sudah tersedia.</span><a href="{{ route('user.books.show', $wait->book) }}" class="btn btn-sm btn-primary">Lihat buku</a></p>
@endforeach
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl">Halo, {{ Str::before(auth()->user()->name, ' ') }}</h1>
        <p class="mt-1 text-muted">{{ $currentLoans->isEmpty() ? 'Anda sedang tidak meminjam buku.' : 'Buku yang sedang Anda bawa:' }}</p>
    </div>
    <a href="{{ route('user.books.index') }}" class="btn btn-primary">Cari buku</a>
</div>

@if($currentLoans->isNotEmpty())
    <ul class="mt-4 grid grid-cols-1 gap-3 lg:grid-cols-2">
        @foreach($currentLoans as $loan)
            <li class="panel flex min-w-0 gap-3 p-3">
                @if($loan->details->first()?->book)<div class="w-16 shrink-0"><x-book-cover :book="$loan->details->first()->book" small /></div>@endif
                <div class="flex min-w-0 flex-1 flex-col items-start gap-3">
                    <p class="font-semibold"><a href="{{ route('user.loans.show', $loan) }}" class="hover:underline">{{ $loan->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') }}</a></p>
                    @if($loan->currentFine() > 0)<p class="text-sm text-danger-text">Denda sampai hari ini Rp {{ number_format($loan->currentFine(), 0, ',', '.') }}</p>@endif
                    <div class="mt-auto"><x-member-loan-actions :loan="$loan" /></div>
                </div>
                <x-due-slip :loan="$loan" />
            </li>
        @endforeach
    </ul>
@endif

<div class="mt-5 flex items-baseline justify-between gap-4">
    <h2 class="text-xl">Pinjaman terakhir</h2>
    <a href="{{ route('user.loans.index') }}" class="link">Lihat semua</a>
</div>
<ul class="panel mt-4 divide-y divide-line">
    @forelse($latestBorrowings as $item)
        <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5">
            <a href="{{ route('user.loans.show', $item) }}" class="font-medium hover:underline">{{ $item->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') ?: $item->transaction_code }}</a>
            <x-loan-status :loan="$item" />
        </li>
    @empty
        <li class="px-4 py-5 text-muted">Belum ada pinjaman. Pilih buku pertama dari katalog.</li>
    @endforelse
</ul>
@endsection
