@props(['loan'])
@php
    $actions = match ($loan->status) {
        'pending' => [['approve', 'Setujui', 'btn-primary'], ['reject', 'Tolak', 'btn-danger']],
        'approved' => [['mark_borrowed', 'Serahkan buku', 'btn-primary']],
        'borrowed' => [['mark_returned', 'Terima kembali', 'btn-primary']],
        default => $loan->hasUnpaidFine() ? [['pay_fine', 'Denda dibayar', 'btn-primary']] : [],
    };
@endphp
@foreach($actions as [$action, $label, $style])
    <form method="POST" action="{{ route('admin.loan_requests.'.$action, $loan) }}" @if(in_array($action, ['reject', 'pay_fine'], true)) onsubmit="return confirm('{{ $label }}: {{ $loan->transaction_code }}?')" @endif>@csrf<button class="btn btn-sm {{ $style }}">{{ $label }}</button></form>
@endforeach
