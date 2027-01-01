@foreach($links as [$route, $label, $icon, $active])
    @php($here = request()->routeIs($active))
    <a href="{{ route($route) }}" @if($here) aria-current="page" @endif class="flex flex-col items-center gap-0.5 py-1.5 text-xs font-medium {{ $here ? 'text-brand-text' : 'text-muted' }}">
        <span class="grid h-7 w-12 place-items-center rounded-full text-lg {{ $here ? 'bg-tint' : '' }}"><i class="bi {{ $icon }}{{ $here && in_array($icon, ['bi-house', 'bi-book', 'bi-bookmark', 'bi-person'], true) ? '-fill' : '' }}" aria-hidden="true"></i></span>{{ $label }}
    </a>
@endforeach
