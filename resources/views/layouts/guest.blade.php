@php
    $member = auth()->user()?->role === 'user';
    $links = $member
        ? [['user.dashboard', 'Beranda', 'bi-house', 'user.dashboard'], ['user.books.index', 'Buku', 'bi-book', 'user.books.*'], ['user.loans.index', 'Pinjaman', 'bi-arrow-left-right', 'user.loans.*'], ['user.saved.index', 'Tersimpan', 'bi-bookmark', 'user.saved.*'], ['user.profile.index', 'Profil', 'bi-person', 'user.profile.*']]
        : [['home', 'Buku', 'bi-book', ['home', 'landing.books*']], ['landing.categories', 'Kategori', 'bi-grid', 'landing.categories']];
@endphp
<!doctype html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body @class(['flex min-h-screen flex-col', 'pb-20 md:pb-0' => $member])>
    <a href="#isi" class="btn sr-only focus:not-sr-only focus:absolute focus:z-50">Langsung ke isi</a>
    <header class="bg-surface">
        <div class="mx-auto flex max-w-6xl items-center gap-2 px-4 py-1.5 sm:px-6">
            <x-logo :href="$member ? route('user.dashboard') : route('home')" />
            <nav aria-label="Utama" class="ml-6 hidden flex-1 gap-1 md:flex">
                @foreach($links as [$route, $label, $icon, $active])
                    <a href="{{ route($route) }}" @if(request()->routeIs($active)) aria-current="page" @endif class="tab inline-flex items-center gap-1.5"><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="ml-auto flex shrink-0 items-center gap-1.5">
                @unless($member)
                    @foreach($links as [$route, $label, $icon, $active])
                        <a href="{{ route($route) }}" aria-label="{{ $label }}" @if(request()->routeIs($active)) aria-current="page" @endif class="tab md:hidden"><i class="bi {{ $icon }}" aria-hidden="true"></i></a>
                    @endforeach
                @endunless
                <x-theme-toggle />
                @guest
                    <a href="{{ route('login') }}" class="btn"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary max-sm:hidden"><i class="bi bi-person-plus" aria-hidden="true"></i>Daftar</a>
                @else
                    @unless($member)<a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="bi bi-speedometer2" aria-hidden="true"></i>Panel admin</a>@endunless
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Keluar</button></form>
                @endguest
            </div>
        </div>
    </header>

    @yield('hero')

    <main id="isi" class="mx-auto w-full max-w-6xl flex-1 px-4 py-4 sm:px-6">
        <x-flash-message />
        @yield('content')
    </main>

    @if($member)
        <nav aria-label="Menu bawah" class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 border-t border-line bg-surface pb-[env(safe-area-inset-bottom)] md:hidden">
            @include('layouts.partials.bottom-links')
        </nav>
    @endif
</body>
</html>
