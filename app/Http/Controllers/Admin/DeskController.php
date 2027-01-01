<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Meja layanan: satu kotak cari untuk mencatat pinjam dan kembali di tempat. */
class DeskController extends Controller
{
    public function index(Request $request, LoanService $loans): View
    {
        $search = trim($request->string('q')->toString());
        $member = $request->integer('member') > 0
            ? User::query()->where('role', 'user')->findOrFail($request->integer('member'))
            : null;
        $members = collect();
        $found = collect();

        if ($search !== '') {
            $members = User::query()->where('role', 'user')->where('status_akun', 'active')
                ->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                ->orderBy('name')->limit(8)->get();
            $found = $this->openLoans()
                ->where(fn ($query) => $query->where('transaction_code', $search)
                    ->orWhereHas('details.book', fn ($book) => $book->where('code', $search)))
                ->limit(20)->get();
        }

        return view('admin.desk.index', [
            'search' => $search,
            'members' => $members,
            'found' => $found,
            'member' => $member,
            'memberLoans' => $member ? $this->openLoans()->where('user_id', $member->id)->get() : collect(),
            'blockedReason' => $member ? $loans->blockedReason($member) : null,
            'remaining' => $member ? max(0, config('library.max_books') - $loans->activeTitles($member)->count()) : 0,
            'books' => $member ? Book::query()->where('stock', '>', 0)->orderBy('title')->limit(500)->get(['id', 'code', 'title']) : collect(),
        ]);
    }

    public function lend(Request $request, LoanService $loans): RedirectResponse
    {
        $data = $request->validate([
            'member' => ['required', 'integer'],
            'code' => ['required', 'string', 'exists:books,code'],
        ], ['code.exists' => 'Tidak ada buku dengan kode itu.']);
        $member = User::query()->where('role', 'user')->where('status_akun', 'active')->findOrFail($data['member']);
        $book = Book::query()->where('code', $data['code'])->firstOrFail();

        $loan = $loans->lendNow($member, $book, $request->user());

        return redirect()->route('admin.desk.index', ['member' => $member->id])
            ->with('success', $book->title.' dipinjamkan ke '.$member->name.' sampai '.$loan->return_date->format('d-m-Y').'.');
    }

    private function openLoans()
    {
        return Borrowing::query()->with(['user', 'details.book'])
            ->where(fn ($query) => $query->whereIn('status', Borrowing::ACTIVE)->orWhere(fn ($fine) => $fine->unpaidFine()))
            ->orderBy('return_date');
    }
}
