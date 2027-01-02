@extends('layouts.guest', ['title' => 'Lupa kata sandi'])

@section('content')
<x-auth-shell heading="Lupa kata sandi" intro="Tulis email akun Anda. Kami kirim tautan untuk membuat kata sandi baru.">
    <form method="POST" action="{{ route('password.email') }}" class="mt-5 space-y-3.5">
        @csrf
        <x-auth-field name="email" label="Email" icon="bi-envelope" type="email" :value="old('email')" autocomplete="username" autofocus required />

        <button class="btn btn-primary min-h-11 w-full"><i class="bi bi-send" aria-hidden="true"></i>Kirim tautan</button>
    </form>
    <p class="mt-4 text-center text-sm"><a href="{{ route('login') }}" class="link">Kembali ke halaman masuk</a></p>
</x-auth-shell>
@endsection
