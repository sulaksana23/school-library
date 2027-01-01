@extends('layouts.user', ['title' => 'Detail pinjaman'])

@section('content')
<a href="{{ route('user.loans.index') }}" class="link">Semua pinjaman</a>
<div class="mt-5 flex flex-wrap items-start justify-between gap-5">
    <div>
        <h1 class="text-3xl">{{ $borrowing->transaction_code }}</h1>
        <p class="mt-2 text-muted">Tunjukkan kode ini kepada petugas saat mengambil atau mengembalikan buku.</p>
        <div class="mt-4 flex flex-wrap items-center gap-3"><x-loan-status :loan="$borrowing" /><x-member-loan-actions :loan="$borrowing" /></div>
    </div>
    @if($borrowing->status === 'borrowed')<x-due-slip :loan="$borrowing" />@endif
</div>
<dl class="mt-5 grid max-w-lg grid-cols-[11rem_1fr] gap-y-2 border-y border-line py-5">
    @php($time = fn ($value) => $value?->timezone(config('library.timezone'))->format('d-m-Y H:i'))
    @foreach(['Tanggal pinjam' => $borrowing->borrow_date?->format('d-m-Y'), 'Batas kembali' => $borrowing->return_date?->format('d-m-Y'), 'Disetujui' => $time($borrowing->approved_at), 'Dikembalikan' => $time($borrowing->returned_at)] as $label => $value)
        @if($value)<dt class="text-muted">{{ $label }}</dt><dd class="font-medium">{{ $value }}</dd>@endif
    @endforeach
    @if($borrowing->currentFine() > 0)
        <dt class="text-muted">{{ $borrowing->status === 'borrowed' ? 'Denda sampai hari ini' : 'Denda' }}</dt>
        <dd class="font-medium">Rp {{ number_format($borrowing->currentFine(), 0, ',', '.') }}{{ $borrowing->fine_paid_at ? ' (lunas)' : '' }}</dd>
    @endif
</dl>
<h2 class="mt-5 text-xl">Buku</h2>
<div class="mt-4 grid grid-cols-3 gap-x-3 gap-y-4 sm:grid-cols-5 lg:grid-cols-8">
    @foreach($borrowing->details as $detail)
        @if($detail->book)
            <a href="{{ route('user.books.show', $detail->book) }}" class="block"><x-book-cover :book="$detail->book" /><span class="mt-2 block font-semibold">{{ $detail->book->title }}</span></a>
        @endif
    @endforeach
</div>
@endsection
