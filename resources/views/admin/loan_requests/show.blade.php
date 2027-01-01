@extends('layouts.admin', ['title' => 'Detail peminjaman'])

@section('content')
<a href="{{ route('admin.loan_requests.index') }}" class="link text-sm">Semua peminjaman</a>
<div class="panel mt-3 p-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3"><h2 class="text-lg">{{ $borrowing->transaction_code }}</h2><x-loan-status :loan="$borrowing" /></div>
        <div class="flex gap-2"><x-admin-loan-actions :loan="$borrowing" /></div>
    </div>
    <dl class="mt-3 grid grid-cols-[8rem_1fr] gap-y-1 border-t border-line pt-3 text-sm">
        @foreach(['Anggota' => $borrowing->user?->name, 'Email' => $borrowing->user?->email, 'Tanggal pinjam' => $borrowing->borrow_date?->format('d-m-Y'), 'Batas kembali' => $borrowing->return_date?->format('d-m-Y'), 'Diperpanjang' => $borrowing->renewals.' kali', 'Catatan' => $borrowing->notes] as $label => $value)
            @if($value)<dt class="text-muted">{{ $label }}</dt><dd class="font-medium break-words">{{ $value }}</dd>@endif
        @endforeach
        @if($borrowing->currentFine() > 0)
            <dt class="text-muted">{{ $borrowing->status === 'borrowed' ? 'Denda hari ini' : 'Denda' }}</dt><dd class="font-medium">Rp {{ number_format($borrowing->currentFine(), 0, ',', '.') }}{{ $borrowing->fine_paid_at ? ' (lunas)' : '' }}</dd>
        @endif
    </dl>
</div>
<h2 class="mt-5 mb-2 text-base">Buku</h2>
<ul class="panel divide-y divide-line">
    @foreach($borrowing->details as $detail)
        <li class="flex items-center gap-3 px-4 py-2.5">
            @if($detail->book)<span class="w-9 shrink-0"><x-book-cover :book="$detail->book" small /></span>@endif
            <span class="text-sm"><span class="block font-semibold">{{ $detail->book?->title }}</span><span class="text-muted">{{ $detail->book?->code }}</span></span>
        </li>
    @endforeach
</ul>
@endsection
