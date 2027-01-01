@extends('layouts.user', ['title' => 'Riwayat Peminjaman'])

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('user.loans.create') }}" class="btn btn-primary"><i class="bi bi-journal-plus me-1"></i>Ajukan Peminjaman</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Kode Transaksi</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Jumlah Buku</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($borrowings as $item)
                <tr>
                    <td>{{ $item->transaction_code }}</td>
                    <td>{{ $item->borrow_date?->format('d-m-Y') }}</td>
                    <td>{{ $item->return_date?->format('d-m-Y') }}</td>
                    <td>{{ $item->details->count() }}</td>
                    <td><x-loan-status :loan="$item" /></td>
                    <td class="d-flex flex-wrap gap-1">
                        <a href="{{ route('user.loans.show', $item) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i>Detail</a>
                        @if($item->status === 'pending')
                            <form method="POST" action="{{ route('user.loans.destroy', $item) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Batalkan</button>
                            </form>
                        @endif
                        @if($item->canRenew())
                            <form method="POST" action="{{ route('user.loans.renew', $item) }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-repeat me-1"></i>Perpanjang {{ config('library.renewal_days') }} hari</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $borrowings->links() }}</div>
@endsection
