@extends('layouts.guest', ['title' => 'Menunggu persetujuan'])

@section('content')
<div class="mx-auto max-w-md py-4">
    <h1 class="text-3xl">Pendaftaran diterima</h1>
    <p class="mt-3 text-lg">Akun Anda belum aktif. Minta petugas perpustakaan menyetujuinya, lalu masuk dengan email dan kata sandi tadi.</p>
    <a href="{{ route('login') }}" class="btn btn-primary mt-6">Ke halaman masuk</a>
</div>
@endsection
