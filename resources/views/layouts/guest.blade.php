@php
    $member = auth()->user()?->role === 'user';
    $links = $member
        ? [['user.dashboard', 'Beranda', 'user.dashboard'], ['user.books.index', 'Buku', 'user.books.*'], ['user.loans.index', 'Pinjaman saya', 'user.loans.*'], ['user.profile.index', 'Profil', 'user.profile.*']]
        : [['home', 'Buku', ['home', 'landing.books*']], ['landing.categories', 'Kategori', 'landing.categories']];
@endphp
<!doctype html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body class="flex min-h-screen flex-col">
    <a href="#isi" class="btn sr-only focus:not-sr-only focus:absolute focus:z-50">Langsung ke isi</a>
    <header class="border-b border-line bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-2 sm:px-6">
            <a href="{{ $member ? route('user.dashboard') : route('home') }}" class="font-display text-lg font-bold">Perpustakaan</a>
            <nav aria-label="Utama" class="hidden items-center gap-6 md:flex">
                @include('layouts.partials.site-links', ['linkClass' => 'py-1 text-sm font-medium'])
            </nav>
            <details data-menu class="relative md:hidden">
                <summary class="btn list-none [&::-webkit-details-marker]:hidden"><i class="bi bi-list text-lg" aria-hidden="true"></i>Menu</summary>
                <nav aria-label="Utama" class="panel absolute right-0 z-40 mt-2 flex w-56 flex-col gap-1 p-3 shadow-xl">
                    @include('layouts.partials.site-links', ['linkClass' => 'rounded px-3 py-2 text-sm font-medium'])
                </nav>
            </details>
        </div>
    </header>

    @yield('hero')

    <main id="isi" class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6">
        <x-flash-message />
        @yield('content')
    </main>
</body>
</html>
