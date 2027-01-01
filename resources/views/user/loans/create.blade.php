@extends('layouts.user', ['title' => 'Ajukan pinjaman'])

@section('content')
<h1 class="text-2xl">Ajukan pinjaman</h1>
<p class="mt-2 max-w-prose text-muted">Anda bisa mengajukan {{ $remaining }} buku lagi. Lama pinjam {{ config('library.loan_days') }} hari sejak buku Anda terima.
@if(config('library.fine_per_day') > 0) Denda terlambat Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }} per buku per hari. @endif</p>
@if($blockedReason)<p role="alert" class="mt-4 rounded-md bg-due/30 px-4 py-3 font-medium">{{ $blockedReason }}</p>@endif

<form method="POST" action="{{ route('user.loans.store') }}" class="mt-6">
    @csrf
    <fieldset>
        <legend class="font-display text-xl font-bold">Pilih buku</legend>
        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @php($chosen = array_map('intval', old('book_ids', [$selectedBookId])))
            @forelse($availableBooks->sortByDesc(fn ($book) => in_array($book->id, $chosen, true)) as $book)
                <label class="panel flex items-center gap-3 p-2.5 hover:border-ink/40 has-checked:border-stamp has-checked:bg-stamp/5 has-checked:ring-1 has-checked:ring-stamp">
                    <span class="w-9 shrink-0"><x-book-cover :book="$book" small /></span>
                    <span class="min-w-0 flex-1"><span class="block text-sm leading-snug font-semibold">{{ $book->title }}</span><span class="text-sm text-muted">{{ $book->stock }} tersedia</span></span>
                    <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" class="size-5 shrink-0 accent-stamp" @checked(in_array($book->id, $chosen, true))>
                </label>
            @empty
                <p class="text-muted">Semua buku sedang dipinjam.</p>
            @endforelse
        </div>
    </fieldset>
    <div class="mt-6 max-w-2xl"><label class="label" for="notes">Catatan untuk petugas (boleh kosong)</label><textarea id="notes" name="notes" rows="2" class="field">{{ old('notes') }}</textarea></div>
    <div class="sticky bottom-0 -mx-4 mt-6 border-t border-line bg-paper px-4 py-3 sm:mx-0 sm:px-0"><button class="btn btn-primary" @disabled($blockedReason !== null || $remaining === 0)>Ajukan pinjaman</button></div>
</form>
@endsection
