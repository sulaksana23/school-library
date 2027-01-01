<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use App\Services\LoanStatistics;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(LoanStatistics $statistics): View
    {
        $today = Borrowing::today();
        $yearAgo = $today->copy()->startOfMonth()->subMonths(11);

        return view('admin.dashboard.index', [
            'trend' => $statistics->trend($yearAgo, $today),
            'byCategory' => $statistics->categories($yearAgo, $today),
            'stats' => [
                'books' => Book::query()->count(),
                'categories' => Category::query()->count(),
                'users' => User::query()->where('role', 'user')->count(),
                'pending_accounts' => User::query()->where('role', 'user')->where('status_akun', 'pending')->count(),
                'active_loans' => Borrowing::query()->whereIn('status', ['approved', 'borrowed'])->count(),
                'pending_loans' => Borrowing::query()->where('status', 'pending')->count(),
                'overdue_loans' => Borrowing::query()->overdue()->count(),
            ],
            'latestBorrowings' => Borrowing::query()
                ->with(['user', 'details.book'])
                ->withCount('details')
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
