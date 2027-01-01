<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanRequestController extends Controller
{
    public function __construct(private readonly LoanService $loans) {}

    public function index(Request $request): View
    {
        $status = trim($request->string('status')->toString());
        $code = trim($request->string('code')->toString());

        $borrowings = Borrowing::query()
            ->with(['user', 'details.book'])
            ->when($status === 'overdue', fn ($query) => $query->overdue())
            ->when($status !== '' && $status !== 'overdue', fn ($query) => $query->where('status', $status))
            ->when($code !== '', fn ($query) => $query->where('transaction_code', 'like', "%{$code}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.loan_requests.index', compact('borrowings', 'status', 'code'));
    }

    public function show(Borrowing $borrowing): View
    {
        $borrowing->load(['user', 'details.book', 'approver']);

        return view('admin.loan_requests.show', compact('borrowing'));
    }

    public function approve(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan pending yang bisa di-ACC.');
        }

        $borrowing->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan peminjaman disetujui.');
    }

    public function reject(Borrowing $borrowing): RedirectResponse
    {
        if (! in_array($borrowing->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'Status saat ini tidak bisa ditolak.');
        }

        $borrowing->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan peminjaman ditolak.');
    }

    public function markBorrowed(Borrowing $borrowing): RedirectResponse
    {
        $this->loans->handOver($borrowing);

        return back()->with('success', 'Buku diserahkan. Masa pinjam dihitung mulai hari ini.');
    }

    public function markReturned(Borrowing $borrowing): RedirectResponse
    {
        $loan = $this->loans->returnBooks($borrowing);

        return back()->with('success', $loan->fine_amount > 0
            ? 'Buku dikembalikan terlambat. Denda: Rp '.number_format($loan->fine_amount, 0, ',', '.').'.'
            : 'Buku berhasil dikembalikan dan stok telah diperbarui.');
    }

    public function payFine(Borrowing $borrowing): RedirectResponse
    {
        $this->loans->payFine($borrowing);

        return back()->with('success', 'Pembayaran denda dicatat.');
    }
}
