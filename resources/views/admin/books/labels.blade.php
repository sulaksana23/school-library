@extends('layouts.admin', ['title' => 'Label buku'])

@section('content')
<form method="GET" class="mb-3 flex flex-wrap items-end gap-2 print:hidden">
    <div><label class="label" for="q">Cari buku</label><input id="q" type="search" name="q" value="{{ $search }}" class="field" placeholder="Judul, pengarang, atau kode"></div>
    <div><label class="label" for="copies">Label per buku</label><input id="copies" type="number" name="copies" min="1" max="20" value="{{ $copies }}" class="field sm:w-28"></div>
    <button class="btn">Tampilkan</button>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
</form>
<p class="mb-3 text-sm text-muted print:hidden">Cetak di kertas A4 dengan skala 100%. Kode di label bisa dipindai di Meja layanan.@if($books->hasPages()) Satu halaman ini memuat {{ $books->count() }} dari {{ $books->total() }} buku.@endif</p>
<ul class="grid grid-cols-2 gap-2 sm:grid-cols-3 print:grid-cols-3 print:gap-0">
    @forelse($books as $book)
        @for($copy = 0; $copy < $copies; $copy++)
            <li class="break-inside-avoid rounded-lg bg-white p-3 text-center text-black print:rounded-none print:border print:border-dashed print:border-neutral-400">
                <p class="truncate text-sm font-semibold">{{ $book->title }}</p>
                <div class="my-1 [&>svg]:h-12 [&>svg]:w-full">{!! \App\Support\Barcode::svg($book->code) ?? '<p class="text-sm">Kode ini tidak bisa dijadikan barcode.</p>' !!}</div>
                <p class="font-semibold tabular-nums">{{ $book->code }}</p>
            </li>
        @endfor
    @empty
        <li class="col-span-full text-muted">Tidak ada buku yang cocok.</li>
    @endforelse
</ul>
<div class="print:hidden">{{ $books->links() }}</div>
@endsection
