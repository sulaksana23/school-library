@extends('layouts.admin', ['title' => 'Ubah kategori'])

@section('content')
<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="panel max-w-3xl p-4">
    @csrf @method('PUT')
    @include('admin.categories.partials.form')
    <div class="mt-4 flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.categories.index') }}" class="btn">Batal</a></div>
</form>
@endsection
