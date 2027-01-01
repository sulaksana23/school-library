@extends('layouts.user', ['title' => 'Buku tersimpan'])

@section('content')
<h1 class="text-3xl">Buku tersimpan</h1>
@if($waits->isNotEmpty())
    <h2 class="mt-5 text-lg">Buku yang Anda tunggu</h2>
    <ul class="panel mt-2 divide-y divide-line">
        @foreach($waits as $wait)
            <li class="flex items-center gap-3 px-4 py-2.5">
                <span class="w-9 shrink-0"><x-book-cover :book="$wait->book" small /></span>
                <div class="min-w-0 flex-1">
                    <a href="{{ route('user.books.show', $wait->book) }}" class="font-semibold hover:underline">{{ $wait->book->title }}</a>
                    <p class="text-sm text-muted">{{ $wait->book->stock > 0 ? 'Sudah tersedia' : ($wait->notified_at ? 'Habis lagi, buka bukunya untuk antre ulang' : 'Urutan ke-'.$wait->position()) }}</p>
                </div>
                <form method="POST" action="{{ route('user.books.leave', $wait->book) }}">@csrf @method('DELETE')<button class="btn btn-sm">Keluar antrean</button></form>
            </li>
        @endforeach
    </ul>
@endif
<div class="mt-5 grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-4 lg:grid-cols-6">
    @forelse($books as $book)
        <x-book-tile :book="$book" :href="route('user.books.show', $book)" />
    @empty
        <p class="col-span-full text-muted">Belum ada buku tersimpan. Buka sebuah buku, lalu tekan Simpan. <a href="{{ route('user.books.index') }}" class="link">Cari buku</a></p>
    @endforelse
</div>
{{ $books->links() }}
@endsection
