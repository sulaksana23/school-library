@extends('layouts.admin', ['title' => 'Kategori'])

@section('content')
<div class="mb-3 flex justify-end"><a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Tambah kategori</a></div>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Status</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($categories as $category)
            <tr>
                <td class="font-semibold"><span class="mr-2 inline-block size-3.5 rounded-full" style="background: {{ \App\Support\CoverArt::palette($category->id)[0] }}" aria-hidden="true"></span>{{ $category->name }}</td>
                <td data-label="Deskripsi">{{ $category->description }}</td>
                <td data-label="Status">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td><div class="flex justify-end gap-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm">Ubah</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Belum ada kategori.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $categories->links() }}
@endsection
