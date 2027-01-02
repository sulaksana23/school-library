@props(['rows', 'title'])
<figure {{ $attributes->class('panel min-w-0 p-3') }}>
    <figcaption class="font-display font-bold">{{ $title }}</figcaption>
    @if($rows->isEmpty())
        <p class="mt-3 text-sm text-muted">Tidak ada peminjaman pada periode ini.</p>
    @else
        <ul class="mt-2 space-y-1 text-sm">
            @foreach($rows as $row)
                {{-- Batang digambar di belakang teks supaya tiap data cukup satu baris. --}}
                <li class="relative flex items-center justify-between gap-3 px-2 py-0.5">
                    <span class="absolute inset-y-0 left-0 rounded bg-chart/20 print:hidden" style="width: {{ round($row['value'] / $rows->max('value') * 100, 2) }}%" aria-hidden="true"></span>
                    <span class="relative min-w-0 truncate"><span class="font-medium">{{ $row['label'] }}</span>@if($row['note'] ?? null)<span class="ml-2 text-muted">{{ $row['note'] }}</span>@endif</span>
                    <span class="relative font-semibold tabular-nums">{{ $row['value'] }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</figure>
