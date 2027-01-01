@extends('layouts.guest', ['title' => 'Masuk'])

@section('content')
<div class="mx-auto max-w-md py-4">
    <h1 class="text-3xl">Masuk</h1>
    <p class="mt-2 text-muted">Untuk meminjam buku dan melihat pinjaman Anda.</p>
    <form method="POST" action="{{ route('login.attempt') }}" class="panel mt-4 space-y-4 p-5">
        @csrf
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" class="field" required autofocus></div>
        <div><label class="label" for="password">Kata sandi</label><input id="password" type="password" name="password" autocomplete="current-password" class="field" required></div>
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1" class="size-4 accent-brand"> Ingat saya</label>
            <a href="{{ route('password.request') }}" class="link">Lupa kata sandi?</a>
        </div>
        <button class="btn btn-primary w-full">Masuk</button>
    </form>
    <p class="mt-4">Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar</a></p>
    @if(app()->isLocal())
        <div class="mt-4 rounded-md bg-due/25 p-4 text-sm">
            <p class="font-semibold">Akun contoh, hanya tampil di komputer pengembangan</p>
            <p class="mt-1">Admin: admin@perpus.test<br>Anggota: user@perpus.test<br>Kata sandi: password123</p>
        </div>
    @endif
</div>
@endsection
