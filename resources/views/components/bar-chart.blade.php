@props(['rows', 'title'])
<figure {{ $attributes->class('panel min-w-0 p-3') }}>
    <figcaption class="font-display font-bold">{{ $title }}</figcaption>
    @if($rows->isEmpty())
        <p class="mt-3 text-sm text-muted">Tidak ada peminjaman pada periode ini.</p>
    @else
        <ul class="mt-3 space-y-1.5 text-sm">
            @foreach($rows as $row)
                <li>
                    <div class="flex items-baseline justify-between gap-3">
                        <span class="min-w-0 truncate"><span class="font-medium">{{ $row['label'] }}</span>@if($row['note'] ?? null)<span class="ml-2 text-muted">{{ $row['note'] }}</span>@endif</span>
                        <span class="font-semibold tabular-nums">{{ $row['value'] }}</span>
                    </div>
                    <div class="mt-0.5 h-1.5" aria-hidden="true"><div class="h-full rounded-r bg-chart" style="width: {{ round($row['value'] / $rows->max('value') * 100, 2) }}%"></div></div>
                </li>
            @endforeach
        </ul>
    @endif
</figure>
