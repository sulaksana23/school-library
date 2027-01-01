@extends('layouts.admin', ['title' => 'Peminjaman'])

@section('content')
<form method="GET" class="mb-3 flex flex-wrap gap-2">
    <input type="search" name="code" value="{{ $code }}" aria-label="Kode transaksi" class="field sm:w-64" placeholder="Kode transaksi">
    <select name="status" aria-label="Status" class="field w-auto">
        <option value="">Semua status</option>
        @foreach([...\App\Models\Borrowing::LABELS, 'overdue' => 'Terlambat'] as $value => $label)
            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="btn">Tampilkan</button>
</form>
<div class="panel relative overflow-x-auto">
    <table class="data">
        <thead><tr><th>Kode</th><th>Anggota</th><th>Buku</th><th>Batas kembali</th><th>Status</th><th><span class="sr-only">Tindakan</span></th></tr></thead>
        <tbody>
        @forelse($borrowings as $item)
            <tr>
                <td><a href="{{ route('admin.loan_requests.show', $item) }}" class="link whitespace-nowrap">{{ $item->transaction_code }}</a></td>
                <td data-label="Anggota" class="whitespace-nowrap">{{ $item->user?->name }}</td>
                <td data-label="Buku" class="md:min-w-48">{{ $item->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') }}</td>
                <td data-label="Batas kembali" class="whitespace-nowrap">{{ $item->return_date?->format('d-m-Y') }}</td>
                <td data-label="Status"><x-loan-status :loan="$item" /></td>
                <td><div class="flex justify-end gap-2"><x-admin-loan-actions :loan="$item" /></div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Tidak ada peminjaman yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $borrowings->links() }}
@endsection
