@extends('layouts.user', ['title' => 'Profil'])

@section('content')
<div class="flex items-center gap-4">
    @if($user->photo)
        <img src="{{ asset('storage/'.$user->photo) }}" alt="Foto {{ $user->name }}" class="size-16 rounded-full object-cover">
    @else
        <span aria-hidden="true" class="grid size-16 place-items-center rounded-full bg-brand font-display text-2xl font-bold text-white">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
    @endif
    <div class="min-w-0"><h1 class="text-3xl">{{ $user->name }}</h1><p class="truncate text-muted">{{ $user->email }}</p></div>
</div>
<form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" class="panel mt-3 max-w-3xl p-3 sm:p-4">
    @csrf @method('PUT')
    <div class="grid grid-cols-2 gap-2.5">
        <div class="col-span-2 sm:col-span-1"><label class="label" for="name">Nama</label><input id="name" name="name" value="{{ old('name', $user->name) }}" class="field" required></div>
        <div class="col-span-2 sm:col-span-1"><label class="label" for="username">Nama pengguna (boleh kosong)</label><input id="username" name="username" value="{{ old('username', $user->username) }}" class="field"></div>
        <div class="col-span-2 sm:col-span-1"><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="field" required></div>
        <div class="col-span-2 sm:col-span-1"><label class="label" for="phone">Nomor HP (boleh kosong)</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="field"></div>
        <div class="col-span-2"><label class="label" for="address">Alamat (boleh kosong)</label><textarea id="address" name="address" rows="2" class="field">{{ old('address', $user->address) }}</textarea></div>
        <div class="col-span-2"><label class="label" for="photo">Ganti foto, maksimal 2 MB</label><input id="photo" type="file" name="photo" accept="image/*" class="field"></div>
        <div><label class="label" for="password">Kata sandi baru</label><input id="password" type="password" name="password" autocomplete="new-password" class="field"></div>
        <div><label class="label" for="password_confirmation">Ulangi kata sandi baru</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="field"></div>
    </div>
    <p class="mt-2 text-sm text-muted">Kosongkan kata sandi kalau tidak ingin menggantinya.</p>
    <button class="btn btn-primary mt-4">Simpan perubahan</button>
</form>
@endsection
