@extends('layouts.guest', ['title' => 'Kata sandi baru'])

@section('content')
<x-auth-shell heading="Buat kata sandi baru">
    <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-3.5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-auth-field name="email" label="Email" icon="bi-envelope" type="email" :value="old('email', $email)" autocomplete="username"  required />
        <x-auth-field name="password" label="Kata sandi baru" icon="bi-lock" type="password" autocomplete="new-password" required />
        <x-auth-field name="password_confirmation" label="Ulangi kata sandi baru" icon="bi-shield-lock" type="password" autocomplete="new-password" required />

        <button class="btn btn-primary min-h-11 w-full"><i class="bi bi-check-lg" aria-hidden="true"></i>Simpan kata sandi</button>
    </form>
</x-auth-shell>
@endsection
