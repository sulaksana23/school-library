@extends('layouts.user', ['title' => 'Ajukan pinjaman'])

@section('content')
<h1 class="text-3xl">Ajukan pinjaman</h1>
<p class="mt-2 max-w-prose text-muted">Anda bisa mengajukan {{ $remaining }} buku lagi. Lama pinjam {{ config('library.loan_days') }} hari sejak buku Anda terima.
@if(config('library.fine_per_day') > 0) Denda terlambat Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }} per buku per hari. @endif</p>
@if($blockedReason)<p role="alert" class="mt-4 rounded-md bg-due/30 px-4 py-3 font-medium">{{ $blockedReason }}</p>@endif

<form method="POST" action="{{ route('user.loans.store') }}" class="mt-4">
    @csrf
    <fieldset>
        <legend class="font-display text-xl font-bold">Pilih buku</legend>
        <div class="mt-2 grid grid-cols-2 gap-1.5 md:grid-cols-3 lg:grid-cols-4">
            @php($chosen = array_map('intval', old('book_ids', [$selectedBookId])))
            @forelse($availableBooks->sortByDesc(fn ($book) => in_array($book->id, $chosen, true)) as $book)
                <label class="panel flex items-center gap-2 p-1.5 hover:bg-tint ring-inset has-checked:bg-tint has-checked:ring-2 has-checked:ring-brand-text">
                    <span class="w-7 shrink-0"><x-book-cover :book="$book" small /></span>
                    <span class="min-w-0 flex-1"><span class="line-clamp-2 text-sm leading-snug font-semibold">{{ $book->title }}</span><span class="text-sm text-muted">{{ $book->stock }} tersedia</span></span>
                    <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" class="size-5 shrink-0 accent-brand" @checked(in_array($book->id, $chosen, true))>
                </label>
            @empty
                <p class="text-muted">Semua buku sedang dipinjam.</p>
            @endforelse
        </div>
    </fieldset>
    <div class="mt-4 max-w-2xl"><label class="label" for="notes">Catatan untuk petugas (boleh kosong)</label><textarea id="notes" name="notes" rows="2" class="field">{{ old('notes') }}</textarea></div>
    <div class="sticky bottom-16 -mx-4 md:bottom-0 mt-4 border-t border-line bg-paper px-4 py-3 sm:mx-0 sm:px-0"><button class="btn btn-primary" @disabled($blockedReason !== null || $remaining === 0)>Ajukan pinjaman</button></div>
</form>
@endsection
