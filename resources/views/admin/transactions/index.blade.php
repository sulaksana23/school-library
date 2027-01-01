@extends('layouts.admin', ['title' => 'Riwayat transaksi'])

@section('content')
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Kode</th><th>Anggota</th><th>Tanggal pinjam</th><th>Batas kembali</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($transactions as $trx)
            <tr>
                <td><a href="{{ route('admin.loan_requests.show', $trx) }}" class="link whitespace-nowrap">{{ $trx->transaction_code }}</a></td>
                <td data-label="Anggota">{{ $trx->user?->name }}</td>
                <td data-label="Tanggal pinjam" class="whitespace-nowrap">{{ $trx->borrow_date?->format('d-m-Y') }}</td>
                <td data-label="Batas kembali" class="whitespace-nowrap">{{ $trx->return_date?->format('d-m-Y') }}</td>
                <td data-label="Status"><x-loan-status :loan="$trx" /></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $transactions->links() }}
@endsection
