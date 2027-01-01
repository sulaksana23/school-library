@props(['loan'])
@if($loan->canRenew())
    <form method="POST" action="{{ route('user.loans.renew', $loan) }}">@csrf<button class="btn btn-sm">Perpanjang {{ config('library.renewal_days') }} hari</button></form>
@endif
@if($loan->status === 'pending')
    <form method="POST" action="{{ route('user.loans.destroy', $loan) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Batalkan</button></form>
@endif
