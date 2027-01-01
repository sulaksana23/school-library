@extends('layouts.admin', ['title' => 'Persetujuan akun'])

@section('content')
<form method="GET" class="flex max-w-sm gap-2"><input type="search" name="q" value="{{ $search }}" aria-label="Cari pengguna" class="field" placeholder="Nama atau email"><button class="btn">Cari</button></form>
<h2 class="mt-5 mb-2 text-base">Menunggu persetujuan</h2>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Nama</th><th>Email</th><th>Mendaftar</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($pendingUsers as $user)
            <tr>
                <td class="font-semibold">{{ $user->name }}</td><td data-label="Email">{{ $user->email }}</td><td data-label="Mendaftar" class="whitespace-nowrap">{{ $user->created_at->timezone(config('library.timezone'))->format('d-m-Y') }}</td>
                <td><div class="flex justify-end gap-2"><form method="POST" action="{{ route('admin.users.approve', $user) }}">@csrf<button class="btn btn-sm btn-primary">Setujui</button></form><form method="POST" action="{{ route('admin.users.reject', $user) }}">@csrf<button class="btn btn-sm btn-danger">Tolak</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Tidak ada akun yang menunggu.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $pendingUsers->links() }}
<h2 class="mt-5 mb-2 text-base">Anggota aktif</h2>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Nama</th><th>Email</th><th>Mendaftar</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($activeUsers as $user)
            <tr>
                <td class="font-semibold">{{ $user->name }}</td><td data-label="Email">{{ $user->email }}</td><td data-label="Mendaftar" class="whitespace-nowrap">{{ $user->created_at->timezone(config('library.timezone'))->format('d-m-Y') }}</td>
                <td><div class="flex justify-end gap-2"><form method="POST" action="{{ route('admin.users.deactivate', $user) }}" onsubmit="return confirm('Nonaktifkan akun ini?')">@csrf<button class="btn btn-sm btn-danger">Nonaktifkan</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Belum ada anggota aktif.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $activeUsers->links() }}
<h2 class="mt-5 mb-2 text-base">Ditolak atau nonaktif</h2>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Nama</th><th>Email</th><th>Mendaftar</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($rejectedUsers as $user)
            <tr>
                <td class="font-semibold">{{ $user->name }}</td><td data-label="Email">{{ $user->email }}</td><td data-label="Mendaftar" class="whitespace-nowrap">{{ $user->created_at->timezone(config('library.timezone'))->format('d-m-Y') }}</td>
                <td><div class="flex justify-end gap-2"><form method="POST" action="{{ route('admin.users.approve', $user) }}">@csrf<button class="btn btn-sm ">Aktifkan kembali</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Tidak ada akun nonaktif.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $rejectedUsers->links() }}
@endsection
