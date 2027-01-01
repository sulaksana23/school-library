@extends('layouts.admin', ['title' => 'Buku'])

@section('content')
<div class="mb-3 flex flex-wrap justify-between gap-2">
    <form method="GET" class="flex w-full gap-2 sm:w-80"><input type="search" name="q" value="{{ $search }}" aria-label="Cari buku" class="field" placeholder="Judul, pengarang, atau kode"><button class="btn">Cari</button></form>
    <div class="flex flex-wrap gap-2"><a href="{{ route('admin.books.labels', array_filter(['q' => $search])) }}" class="btn">Cetak label</a><a href="{{ route('admin.books.export') }}" class="btn">Ekspor CSV</a><a href="{{ route('admin.books.create') }}" class="btn btn-primary">Tambah buku</a></div>
</div>
<details class="panel mb-3 px-4 py-2.5 text-sm" @if($errors->has('file')) open @endif>
    <summary class="font-semibold">Impor buku dari CSV</summary>
    <form method="POST" action="{{ route('admin.books.import') }}" enctype="multipart/form-data" class="mt-3 flex flex-wrap items-end gap-2">
        @csrf
        <div><label class="label" for="import-file">Berkas CSV, maksimal 1.000 buku</label><input id="import-file" type="file" name="file" accept=".csv,text/csv" class="field" required></div>
        <button class="btn btn-primary">Impor</button>
        <a href="{{ route('admin.books.import_template') }}" class="btn">Unduh contoh</a>
    </form>
</details>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Buku</th><th>Kode</th><th>Kategori</th><th class="text-right">Stok</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($books as $book)
            <tr>
                <td class="md:min-w-56"><div class="flex items-center gap-3"><span class="w-8 shrink-0"><x-book-cover :book="$book" small /></span><span><span class="block font-semibold">{{ $book->title }}</span><span class="text-muted">{{ $book->author }}</span></span></div></td>
                <td data-label="Kode" class="whitespace-nowrap">{{ $book->code }}</td>
                <td data-label="Kategori">{{ $book->category?->name ?: 'Belum diisi' }}</td>
                <td data-label="Stok" @class(['text-right tabular-nums', 'font-semibold text-danger-text' => $book->stock < 1])>{{ $book->stock }}</td>
                <td><div class="flex justify-end gap-2">
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm">Ubah</a>
                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted">Tidak ada buku yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $books->links() }}
@endsection
