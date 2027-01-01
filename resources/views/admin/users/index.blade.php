@extends('layouts.admin', ['title' => 'Pengguna'])

@section('content')
<div class="mb-3 flex flex-wrap justify-between gap-2">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" aria-label="Cari pengguna" class="field sm:w-56" placeholder="Nama atau email">
        <select name="role" aria-label="Peran" class="field w-auto"><option value="">Semua peran</option><option value="admin" @selected($role === 'admin')>Admin</option><option value="user" @selected($role === 'user')>Anggota</option></select>
        <button class="btn">Cari</button>
    </form>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah pengguna</a>
</div>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Nomor HP</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($users as $item)
            <tr>
                <td class="font-semibold">{{ $item->name }}</td><td data-label="Email">{{ $item->email }}</td>
                <td data-label="Peran">{{ $item->role === 'admin' ? 'Admin' : 'Anggota' }}</td>
                <td data-label="Status">{{ ['active' => 'Aktif', 'pending' => 'Menunggu', 'rejected' => 'Nonaktif'][$item->status_akun] ?? $item->status_akun }}</td>
                <td data-label="Nomor HP">{{ $item->phone }}</td>
                <td><div class="flex justify-end gap-2">
                    <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-sm">Ubah</a>
                    @if(auth()->id() !== $item->id)<form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>@endif
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Tidak ada pengguna yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
