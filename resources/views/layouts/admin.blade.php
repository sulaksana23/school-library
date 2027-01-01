@php
    $links = [
        ['admin.dashboard', 'Beranda', 'bi-house', 'admin.dashboard'],
        ['admin.loan_requests.index', 'Peminjaman', 'bi-arrow-left-right', 'admin.loan_requests.*'],
        ['admin.books.index', 'Buku', 'bi-book', 'admin.books.*'],
        ['admin.categories.index', 'Kategori', 'bi-bookmark', 'admin.categories.*'],
        ['admin.users.index', 'Pengguna', 'bi-people', ['admin.users.index', 'admin.users.create', 'admin.users.edit']],
        ['admin.users.pending', 'Persetujuan akun', 'bi-person-check', 'admin.users.pending'],
        ['admin.transactions.index', 'Riwayat transaksi', 'bi-clock-history', 'admin.transactions.*'],
        ['admin.reports.index', 'Laporan', 'bi-bar-chart', 'admin.reports.*'],
        ['admin.reviews.index', 'Ulasan', 'bi-star', 'admin.reviews.*'],
    ];
@endphp
<!doctype html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body class="min-h-screen lg:grid lg:grid-cols-[13.5rem_minmax(0,1fr)] print:block">
    <a href="#isi" class="btn sr-only focus:not-sr-only focus:absolute focus:z-50">Langsung ke isi</a>
    <aside class="hidden bg-ink p-3 text-white lg:block print:hidden">
        <div class="sticky top-4">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 font-display text-lg font-bold">Perpustakaan</a>
            <nav aria-label="Admin" class="mt-4 flex flex-col gap-0.5">@include('layouts.partials.admin-links')</nav>
        </div>
    </aside>
    <div class="min-w-0">
        <header class="flex items-center justify-between gap-3 border-b border-line bg-white px-4 py-2 sm:px-6">
            <h1 class="min-w-0 text-xl">{{ $title ?? 'Admin' }}</h1>
            <div class="flex items-center gap-2 print:hidden">
                <a href="{{ route('home') }}" class="btn hidden sm:inline-flex">Lihat katalog</a>
                <details data-menu class="relative lg:hidden">
                    <summary class="btn list-none [&::-webkit-details-marker]:hidden"><i class="bi bi-list text-lg" aria-hidden="true"></i>Menu</summary>
                    <nav aria-label="Admin" class="absolute right-0 z-40 mt-2 flex w-64 flex-col gap-0.5 rounded-lg bg-ink p-3 text-white shadow-xl">@include('layouts.partials.admin-links')</nav>
                </details>
            </div>
        </header>
        <main id="isi" class="mx-auto max-w-6xl px-4 py-5 sm:px-6">
            <x-flash-message />
            @yield('content')
        </main>
    </div>
</body>
</html>
