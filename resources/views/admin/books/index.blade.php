@extends('layouts.admin', ['title' => 'Kelola Buku'])

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari buku">
        <button class="btn btn-outline-primary">Cari</button>
    </form>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.books.export') }}" class="btn btn-outline-secondary">Ekspor CSV</a>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">Tambah Buku</a>
    </div>
</div>

<details class="card card-body mb-3" @if($errors->has('file')) open @endif>
    <summary class="fw-semibold">Impor buku dari CSV</summary>
    <form method="POST" action="{{ route('admin.books.import') }}" enctype="multipart/form-data" class="d-flex flex-wrap align-items-end gap-2 mt-3">
        @csrf
        <div>
            <label class="form-label" for="import-file">Berkas CSV (maks. 1.000 buku)</label>
            <input id="import-file" type="file" name="file" accept=".csv,text/csv" class="form-control" required>
        </div>
        <button class="btn btn-primary">Impor</button>
        <a href="{{ route('admin.books.import_template') }}" class="btn btn-outline-secondary">Unduh template</a>
    </form>
</details>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>Kode</th><th>Judul</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->code }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->category?->name ?: '-' }}</td>
                    <td>{{ $book->stock }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Data kosong.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $books->links() }}</div>
@endsection
