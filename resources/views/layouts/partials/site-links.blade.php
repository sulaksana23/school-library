@foreach($links as [$route, $label, $active])
    <a href="{{ route($route) }}" @if(request()->routeIs($active)) aria-current="page" @endif
        class="{{ $linkClass }} {{ request()->routeIs($active) ? 'text-stamp underline decoration-2 underline-offset-8' : 'text-muted hover:text-ink' }}">{{ $label }}</a>
@endforeach
@guest
    <a href="{{ route('login') }}" class="{{ $linkClass }} text-muted hover:text-ink">Masuk</a>
    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
@else
    @unless($member)
        <a href="{{ route('dashboard') }}" class="{{ $linkClass }} text-muted hover:text-ink">Panel admin</a>
    @endunless
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn w-full">Keluar</button></form>
@endguest
