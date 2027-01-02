@extends('layouts.guest', ['title' => 'Daftar'])

@section('content')
<x-auth-shell heading="Daftar anggota" intro="Petugas perpustakaan akan memeriksa akun Anda sebelum bisa dipakai.">
    <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-3.5">
        @csrf
        <x-auth-field name="name" label="Nama lengkap" icon="bi-person" type="text" :value="old('name')" autocomplete="name" autofocus required />
        <x-auth-field name="email" label="Email" icon="bi-envelope" type="email" :value="old('email')" autocomplete="username"  required />
        <x-auth-field name="password" label="Kata sandi" icon="bi-lock" type="password" autocomplete="new-password" required />
        <x-auth-field name="password_confirmation" label="Ulangi kata sandi" icon="bi-shield-lock" type="password" autocomplete="new-password" required />

        <button class="btn btn-primary min-h-11 w-full"><i class="bi bi-person-plus" aria-hidden="true"></i>Daftar</button>
    </form>
    <p class="mt-4 text-center text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk</a></p>
</x-auth-shell>
@endsection
