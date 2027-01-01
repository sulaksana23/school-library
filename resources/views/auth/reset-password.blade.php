@extends('layouts.guest', ['title' => 'Kata sandi baru'])

@section('content')
<div class="mx-auto max-w-md py-4">
    <h1 class="text-2xl">Buat kata sandi baru</h1>
    <form method="POST" action="{{ route('password.update') }}" class="panel mt-5 space-y-4 p-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="username" class="field" required></div>
        <div><label class="label" for="password">Kata sandi baru</label><input id="password" type="password" name="password" autocomplete="new-password" class="field" required></div>
        <div><label class="label" for="password_confirmation">Ulangi kata sandi baru</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="field" required></div>
        <button class="btn btn-primary w-full">Simpan kata sandi</button>
    </form>
</div>
@endsection
