@props(['loan'])
@php
    $tone = $loan->lateDays() > 0 ? 'bg-danger text-white' : ([
        'pending' => 'bg-due text-[#2a1c00]',
        'approved' => 'bg-tint text-brand-text',
        'borrowed' => 'bg-brand text-white',
        'returned' => 'bg-paper text-muted',
    ][$loan->status] ?? 'bg-line text-ink');
@endphp
<span class="inline-flex flex-wrap gap-1">
    <span class="chip {{ $tone }}">{{ $loan->statusLabel() }}</span>
    @if($loan->hasUnpaidFine())
        <span class="chip bg-danger text-white">Denda Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</span>
    @endif
</span>
