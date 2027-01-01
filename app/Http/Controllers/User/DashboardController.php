<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BookWait;
use App\Models\Borrowing;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();

        $current = Borrowing::query()->with('details.book')->where('user_id', $userId)->where('status', 'borrowed')->orderBy('return_date')->get();

        return view('user.dashboard.index', [
            'currentLoans' => $current,
            'availableWaits' => BookWait::query()->with('book')->where('user_id', $userId)->whereNotNull('notified_at')->whereHas('book', fn ($book) => $book->where('stock', '>', 0))->get(),
            'unpaidFine' => (int) Borrowing::query()->where('user_id', $userId)->unpaidFine()->sum('fine_amount'),
            'latestBorrowings' => Borrowing::query()
                ->with('details.book')
                ->where('user_id', $userId)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
