<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function __construct(private readonly LoanService $loans) {}

    public function index(): View
    {
        return view('user.loans.index', [
            'borrowings' => Borrowing::query()
                ->with('details.book')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Borrowing $borrowing): View
    {
        $this->authorizeBorrowingOwner($borrowing);

        $borrowing->load('details.book');

        return view('user.loans.show', compact('borrowing'));
    }

    public function create(Request $request): View
    {
        $selectedBookId = $request->integer('book_id');

        return view('user.loans.create', [
            'availableBooks' => Book::query()->where('stock', '>', 0)->orderBy('title')->get(),
            'selectedBookId' => $selectedBookId,
            'blockedReason' => $this->loans->blockedReason($request->user()),
            'remaining' => max(0, config('library.max_books') - $this->loans->activeTitles($request->user())->count()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_ids' => ['required', 'array', 'min:1'],
            'book_ids.*' => ['integer', 'exists:books,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $loan = $this->loans->request($request->user(), $validated['book_ids'], $validated['notes'] ?? null);

        return redirect()
            ->route('user.loans.index')
            ->with('success', "Pengajuan peminjaman berhasil dikirim. Kode transaksi Anda: {$loan->transaction_code}");
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        $this->authorizeBorrowingOwner($borrowing);

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan pending yang bisa dibatalkan.');
        }

        $transactionCode = $borrowing->transaction_code;
        $borrowing->delete();

        return redirect()
            ->route('user.loans.index')
            ->with('success', "Pengajuan {$transactionCode} berhasil dibatalkan.");
    }

    public function renew(Borrowing $borrowing): RedirectResponse
    {
        $this->authorizeBorrowingOwner($borrowing);
        $loan = $this->loans->renew($borrowing);

        return back()->with('success', 'Pinjaman diperpanjang sampai '.$loan->return_date->format('d-m-Y').'.');
    }

    private function authorizeBorrowingOwner(Borrowing $borrowing): void
    {
        abort_if($borrowing->user_id !== auth()->id(), 403);
    }
}
