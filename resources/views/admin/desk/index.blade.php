@extends('layouts.admin', ['title' => 'Meja layanan'])

@section('content')
<form method="GET" role="search" class="flex max-w-xl gap-2">
    <input type="search" name="q" value="{{ $search }}" aria-label="Cari anggota, buku, atau pinjaman" placeholder="Nama anggota, kode buku, atau kode pinjaman" class="field min-h-10" @unless($member) autofocus @endunless>
    <button class="btn btn-primary">Cari</button>
</form>

@if($member)
    <div class="mt-4 grid items-start gap-3 lg:grid-cols-[2fr_3fr]">
        <section class="panel p-4">
            <h2 class="text-xl">{{ $member->name }}</h2>
            <p class="text-sm break-words text-muted">{{ $member->email }}</p>
            @if($blockedReason)
                <p role="alert" class="mt-3 rounded-lg bg-due/30 px-3 py-2 text-sm font-medium">{{ $blockedReason }}</p>
            @elseif($member->status_akun !== 'active')
                <p class="mt-3 text-sm">Akun ini belum aktif. <a href="{{ route('admin.users.pending') }}" class="link">Buka persetujuan akun</a></p>
            @elseif($remaining === 0)
                <p class="mt-3 text-sm">Jatah {{ config('library.max_books') }} buku sudah terpakai semua.</p>
            @else
                <form method="POST" action="{{ route('admin.desk.lend') }}" class="mt-3">
                    @csrf
                    <input type="hidden" name="member" value="{{ $member->id }}">
                    <label class="label" for="code">Kode buku yang dipinjam</label>
                    <div class="flex gap-2"><input id="code" name="code" list="daftar-buku" value="{{ old('code') }}" autocomplete="off" class="field" placeholder="Pindai atau ketik" required autofocus><button class="btn btn-primary">Pinjamkan</button></div>
                    <datalist id="daftar-buku">@foreach($books as $book)<option value="{{ $book->code }}">{{ $book->title }}</option>@endforeach</datalist>
                    <p class="mt-2 text-sm text-muted">Masih boleh meminjam {{ $remaining }} buku.</p>
                </form>
            @endif
        </section>
        <section><h2 class="sr-only">Pinjaman {{ $member->name }}</h2><x-desk-loans :loans="$memberLoans" empty="Tidak ada buku yang sedang dipinjam." /></section>
    </div>
@elseif($search !== '')
    @if($members->isNotEmpty())
        <h2 class="mt-5 mb-2 text-lg">Anggota</h2>
        <ul class="panel divide-y divide-line">
            @foreach($members as $item)
                <li><a href="{{ route('admin.desk.index', ['member' => $item->id]) }}" class="flex items-center justify-between gap-3 px-4 py-2.5 hover:underline"><span class="min-w-0"><span class="block font-semibold">{{ $item->name }}</span><span class="block truncate text-sm text-muted">{{ $item->email }}</span></span><i class="bi bi-chevron-right text-muted" aria-hidden="true"></i></a></li>
            @endforeach
        </ul>
    @endif
    @if($found->isNotEmpty())
        <h2 class="mt-5 mb-2 text-lg">Pinjaman yang cocok</h2>
        <x-desk-loans :loans="$found" with-member />
    @endif
    @if($members->isEmpty() && $found->isEmpty())
        <div class="panel mt-3 max-w-xl px-4 py-6 text-center">
            <i class="bi bi-search text-2xl text-muted" aria-hidden="true"></i>
            <p class="mt-2 font-semibold break-words">Tidak ada anggota atau pinjaman yang cocok dengan “{{ $search }}”</p>
            <p class="mt-1 text-sm text-muted">Hanya anggota aktif yang muncul di sini. Kode buku dan kode pinjaman harus ditulis lengkap.</p>
            <div class="mt-3 flex flex-wrap justify-center gap-2">
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus" aria-hidden="true"></i>Tambah anggota</a>
                <a href="{{ route('admin.users.index', ['q' => $search]) }}" class="btn"><i class="bi bi-people" aria-hidden="true"></i>Cari di semua pengguna</a>
                <a href="{{ route('admin.desk.index') }}" class="btn">Bersihkan</a>
            </div>
        </div>
    @endif
@else
    <dl class="mt-5 grid max-w-2xl gap-x-8 gap-y-4 sm:grid-cols-2">
        <div><dt class="font-display text-lg font-bold">Meminjamkan</dt><dd class="text-muted">Cari nama anggota, pilih, lalu pindai kode bukunya.</dd></div>
        <div><dt class="font-display text-lg font-bold">Menerima kembali</dt><dd class="text-muted">Pindai kode buku, lalu tekan Terima kembali.</dd></div>
    </dl>
@endif
@endsection
