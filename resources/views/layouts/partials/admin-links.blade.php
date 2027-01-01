@foreach($links as [$route, $label, $icon, $active])
    <a href="{{ route($route) }}" @if(request()->routeIs($active)) aria-current="page" @endif
        class="flex items-center gap-3 rounded-md px-3 py-1.5 text-sm font-medium focus-visible:outline-due {{ request()->routeIs($active) ? 'bg-white text-ink' : 'text-white/85 hover:bg-white/10' }}">
        <i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}
    </a>
@endforeach
<form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-white/20 pt-3">
    @csrf
    <button class="flex w-full items-center gap-3 rounded-md px-3 py-1.5 text-sm font-medium text-white/85 hover:bg-white/10 focus-visible:outline-due"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Keluar</button>
</form>
