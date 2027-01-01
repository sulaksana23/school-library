@extends('layouts.user', ['title' => 'Pinjaman saya'])

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-3xl">Pinjaman saya</h1>
    <a href="{{ route('user.loans.create') }}" class="btn btn-primary">Ajukan pinjaman</a>
</div>
<ul class="panel mt-4 divide-y divide-line">
    @forelse($borrowings as $item)
        <li class="flex flex-wrap items-center gap-x-6 gap-y-1.5 px-4 py-2">
            <div class="min-w-0 flex-1 basis-64">
                <a href="{{ route('user.loans.show', $item) }}" class="font-semibold hover:underline">{{ $item->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') ?: 'Lihat pinjaman' }}</a>
                <p class="mt-0.5 text-sm text-muted">{{ $item->transaction_code }}</p>
            </div>
            <p class="text-sm">{{ $item->status === 'borrowed' ? 'Kembalikan sebelum' : 'Batas kembali' }} <strong>{{ $item->return_date?->format('d-m-Y') }}</strong></p>
            <x-loan-status :loan="$item" />
            <div class="flex gap-2 empty:hidden"><x-member-loan-actions :loan="$item" /></div>
        </li>
    @empty
        <li class="px-4 py-5 text-muted">Belum ada pinjaman.</li>
    @endforelse
</ul>
{{ $borrowings->links() }}
@endsection
