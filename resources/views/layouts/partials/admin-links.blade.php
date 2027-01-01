@foreach($groups as $group => $items)
    @if($group !== '')<p class="mt-2.5 mb-0.5 px-3 text-xs text-muted">{{ $group }}</p>@endif
    @foreach($items as [$route, $label, $icon, $active])
        @php($here = request()->routeIs($active))
        <a href="{{ route($route) }}" @if($here) aria-current="page" @endif class="flex items-center gap-3 rounded-full px-3 py-1.5 text-sm font-medium {{ $here ? 'bg-tint text-brand-text' : 'text-ink hover:bg-paper' }}">
            <i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}
        </a>
    @endforeach
@endforeach
<div class="mt-4 border-t border-line pt-3">
    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-full px-3 py-1.5 text-sm font-medium hover:bg-paper"><i class="bi bi-shop-window" aria-hidden="true"></i>Lihat katalog</a>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="flex w-full items-center gap-3 rounded-full px-3 py-1.5 text-sm font-medium hover:bg-paper"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Keluar</button></form>
</div>
