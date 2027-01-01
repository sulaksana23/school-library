@props(['loan'])
@php
    $tone = $loan->lateDays() > 0 ? 'danger' : ['pending' => 'warning', 'approved' => 'info', 'borrowed' => 'primary', 'returned' => 'success', 'rejected' => 'secondary'][$loan->status] ?? 'secondary';
@endphp
<span class="badge text-bg-{{ $tone }}">{{ $loan->statusLabel() }}</span>
@if($loan->hasUnpaidFine())
    <span class="badge text-bg-danger">Denda Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</span>
@endif
