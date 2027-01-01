@props(['points', 'title', 'unit' => 'buku', 'height' => 'h-32'])
@php
    $top = max(1, $points->max('value'));
    // Batas atas bulat supaya garis bantu menunjuk angka utuh.
    $step = collect([1, 2, 5, 10, 20, 25, 50, 100, 200, 250, 500, 1000])->first(fn ($value) => $value * 4 >= $top, (int) ceil($top / 4));
    $lines = (int) ceil($top / $step);
    $max = $step * $lines;
    $every = (int) ceil($points->count() / 6);
@endphp
<figure {{ $attributes->class('panel min-w-0 p-3') }}>
    <figcaption class="font-display font-bold">{{ $title }}</figcaption>
    @if($points->sum('value') === 0)
        <p class="mt-3 text-sm text-muted">Tidak ada peminjaman pada periode ini.</p>
    @else
        <div class="mt-4 flex gap-2" aria-hidden="true">
            <div class="relative {{ $height }} w-7 shrink-0 text-right text-xs text-muted tabular-nums">
                @foreach(range(0, $lines) as $line)<span class="absolute right-0 translate-y-1/2" style="bottom: {{ $line / $lines * 100 }}%">{{ $line * $step }}</span>@endforeach
            </div>
            <div class="min-w-0 flex-1">
                <div class="relative {{ $height }}">
                    @foreach(range(0, $lines) as $line)<span class="absolute inset-x-0 border-t {{ $line === 0 ? 'border-muted' : 'border-line' }}" style="bottom: {{ $line / $lines * 100 }}%"></span>@endforeach
                    <div class="absolute inset-0 flex">
                        @foreach($points as $point)
                            <div class="group relative flex h-full min-w-0 flex-1 items-end justify-center px-px hover:bg-ink/5">
                                <div class="w-full max-w-6 rounded-t bg-chart group-hover:opacity-80" style="height: {{ round($point['value'] / $max * 100, 2) }}%"></div>
                                <div class="pointer-events-none absolute bottom-full z-10 mb-1 hidden rounded bg-ink px-2 py-1 text-xs whitespace-nowrap text-paper group-hover:block {{ $loop->index < $loop->count / 4 ? 'left-0' : ($loop->index >= $loop->count * 3 / 4 ? 'right-0' : 'left-1/2 -translate-x-1/2') }}"><strong>{{ $point['value'] }} {{ $unit }}</strong> {{ $point['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-1 flex h-4 text-xs text-muted">
                    @foreach($points as $point)<span class="relative min-w-0 flex-1">@if($loop->index % $every === 0)<span class="absolute left-1/2 -translate-x-1/2 whitespace-nowrap">{{ $point['short'] }}</span>@endif</span>@endforeach
                </div>
            </div>
        </div>
        <details class="mt-3 text-sm print:hidden">
            <summary class="text-muted">Lihat angkanya</summary>
            <table class="mt-2 w-full max-w-xs">
                <caption class="sr-only">{{ $title }}</caption>
                @foreach($points->where('value', '>', 0) as $point)<tr><th scope="row" class="py-0.5 text-left font-normal">{{ $point['label'] }}</th><td class="text-right font-semibold tabular-nums">{{ $point['value'] }}</td></tr>@endforeach
            </table>
        </details>
    @endif
</figure>
