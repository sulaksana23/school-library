@extends('layouts.admin', ['title' => 'Tambah buku'])

@section('content')
<form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="panel max-w-3xl p-4">
    @csrf
    @include('admin.books.partials.form')
    <div class="mt-4 flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.books.index') }}" class="btn">Batal</a></div>
</form>
@endsection
