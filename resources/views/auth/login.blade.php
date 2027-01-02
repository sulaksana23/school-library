@extends('layouts.guest', ['title' => 'Masuk'])

@section('content')
<x-auth-shell heading="Selamat datang" intro="Masuk untuk meminjam buku dan melihat pinjaman Anda.">
    <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-3.5">
        @csrf
        <x-auth-field name="email" label="Email" icon="bi-envelope" type="email" :value="old('email')" autocomplete="username" autofocus required />
        <x-auth-field name="password" label="Kata sandi" icon="bi-lock" type="password" autocomplete="current-password" required />
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1" class="size-4 accent-brand"> Ingat saya</label>
            <a href="{{ route('password.request') }}" class="link">Lupa kata sandi?</a>
        </div>
        <button class="btn btn-primary min-h-11 w-full"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>Masuk</button>
    </form>
    <p class="mt-4 text-center text-sm">Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar</a></p>
    @if(app()->isLocal())
        <div class="mt-4 rounded-lg bg-due/25 p-3 text-sm">
            <p class="font-semibold">Akun contoh, hanya tampil di komputer pengembangan</p>
            <p class="mt-1">Admin: admin@perpus.test<br>Anggota: user@perpus.test<br>Kata sandi: password123</p>
        </div>
    @endif
</x-auth-shell>
@endsection
