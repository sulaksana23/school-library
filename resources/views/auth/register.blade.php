@extends('layouts.guest', ['title' => 'Daftar'])

@section('content')
<div class="mx-auto max-w-md py-4">
    <h1 class="text-3xl">Daftar anggota</h1>
    <p class="mt-2 text-muted">Petugas perpustakaan akan memeriksa akun Anda sebelum bisa dipakai.</p>
    <form method="POST" action="{{ route('register.store') }}" class="panel mt-4 space-y-4 p-5">
        @csrf
        <div><label class="label" for="name">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" class="field" required></div>
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" class="field" required></div>
        <div><label class="label" for="password">Kata sandi</label><input id="password" type="password" name="password" autocomplete="new-password" class="field" required></div>
        <div><label class="label" for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="field" required></div>
        <button class="btn btn-primary w-full">Daftar</button>
    </form>
    <p class="mt-4">Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk</a></p>
</div>
@endsection
