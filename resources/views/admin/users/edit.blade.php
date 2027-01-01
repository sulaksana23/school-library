@extends('layouts.admin', ['title' => 'Ubah pengguna'])

@section('content')
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="panel max-w-3xl p-4">
    @csrf @method('PUT')
    @include('admin.users.partials.form')
    <div class="mt-4 flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.users.index') }}" class="btn">Batal</a></div>
</form>
@endsection
