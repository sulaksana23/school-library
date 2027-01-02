@extends('layouts.admin', ['title' => 'Pengaturan'])

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="panel max-w-2xl p-4">
    @csrf @method('PUT')
    <label class="label" for="name">Nama perpustakaan</label>
    <input id="name" name="name" value="{{ old('name', config('library.name')) }}" maxlength="60" class="field" required>
    <div class="mt-2.5 grid grid-cols-2 items-start gap-2.5">
        @foreach([
            ['loan_days', 'Lama pinjam (hari)', 1, 'Berlaku untuk buku yang diserahkan setelah ini.'],
            ['max_books', 'Batas buku per anggota', 1, 'Termasuk yang masih diajukan.'],
            ['renewal_days', 'Tambahan saat diperpanjang (hari)', 1, null],
            ['max_renewals', 'Batas perpanjangan per pinjaman', 0, 'Isi 0 kalau tidak boleh diperpanjang.'],
            ['fine_per_day', 'Denda per buku per hari (Rp)', 0, 'Isi 0 kalau tanpa denda. Juga berlaku untuk buku yang sekarang terlambat.'],
        ] as [$key, $label, $min, $help])
            <div>
                <label class="label" for="{{ $key }}">{{ $label }}</label>
                <input id="{{ $key }}" type="number" name="{{ $key }}" min="{{ $min }}" value="{{ old($key, config('library.'.$key)) }}" class="field" required @if($help) aria-describedby="{{ $key }}-help" @endif>
                @if($help)<p id="{{ $key }}-help" class="mt-1 text-sm text-muted">{{ $help }}</p>@endif
            </div>
        @endforeach
    </div>
    <button class="btn btn-primary mt-4">Simpan</button>
</form>
@endsection
