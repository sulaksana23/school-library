@props(['loan'])
@php
    $tone = $loan->lateDays() > 0 ? 'bg-cloth-red text-white' : ([
        'pending' => 'bg-due/30 text-ink',
        'approved' => 'bg-cloth-teal/15 text-cloth-teal',
        'borrowed' => 'bg-stamp/12 text-stamp',
        'returned' => 'bg-cloth-green/12 text-cloth-green',
    ][$loan->status] ?? 'bg-line text-ink');
@endphp
<span class="inline-flex flex-wrap gap-1">
    <span class="chip {{ $tone }}">{{ $loan->statusLabel() }}</span>
    @if($loan->hasUnpaidFine())
        <span class="chip bg-cloth-red text-white">Denda Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</span>
    @endif
</span>
