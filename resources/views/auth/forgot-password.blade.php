@extends('layouts.guest', ['title' => 'Lupa kata sandi'])

@section('content')
<div class="mx-auto max-w-md py-4">
    <h1 class="text-2xl">Lupa kata sandi</h1>
    <p class="mt-2 text-muted">Tulis email akun Anda. Kami kirim tautan untuk membuat kata sandi baru.</p>
    <form method="POST" action="{{ route('password.email') }}" class="panel mt-5 space-y-4 p-5">
        @csrf
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" class="field" required autofocus></div>
        <button class="btn btn-primary w-full">Kirim tautan</button>
    </form>
    <p class="mt-4"><a href="{{ route('login') }}" class="link">Kembali ke halaman masuk</a></p>
</div>
@endsection
