<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeskController as AdminDeskController;
use App\Http\Controllers\Admin\LoanRequestController as AdminLoanRequestController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookPdfController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\BookListController as UserBookListController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\LoanController as UserLoanController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\ReviewController as UserReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/books', [LandingController::class, 'books'])->name('landing.books');
Route::get('/books/{book}', [LandingController::class, 'show'])->name('landing.books.show');
Route::get('/categories', [LandingController::class, 'categories'])->name('landing.categories');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1,forgot:')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:10,1,reset:')->name('password.update');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1,register:')->name('register.store');
    Route::get('/register/pending', [AuthController::class, 'registerPending'])->name('register.pending');
});

Route::middleware(['auth', 'account.active'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::get('/books/{book}/pdf', BookPdfController::class)->name('books.pdf');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/books/export', [AdminBookController::class, 'export'])->name('books.export');
        Route::get('/books/import-template', [AdminBookController::class, 'importTemplate'])->name('books.import_template');
        Route::get('/books/labels', [AdminBookController::class, 'labels'])->name('books.labels');
        Route::post('/books/import', [AdminBookController::class, 'import'])->name('books.import');
        Route::resource('books', AdminBookController::class)->except(['show']);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('/users/pending', [UserApprovalController::class, 'index'])->name('users.pending');
        Route::post('/users/{user}/approve', [UserApprovalController::class, 'approve'])->name('users.approve');
        Route::post('/users/{user}/reject', [UserApprovalController::class, 'reject'])->name('users.reject');
        Route::post('/users/{user}/deactivate', [UserApprovalController::class, 'deactivate'])->name('users.deactivate');

        Route::get('/loan-requests', [AdminLoanRequestController::class, 'index'])->name('loan_requests.index');
        Route::get('/loan-requests/{borrowing}', [AdminLoanRequestController::class, 'show'])->name('loan_requests.show');
        Route::post('/loan-requests/{borrowing}/approve', [AdminLoanRequestController::class, 'approve'])->name('loan_requests.approve');
        Route::post('/loan-requests/{borrowing}/reject', [AdminLoanRequestController::class, 'reject'])->name('loan_requests.reject');
        Route::post('/loan-requests/{borrowing}/mark-borrowed', [AdminLoanRequestController::class, 'markBorrowed'])->name('loan_requests.mark_borrowed');
        Route::post('/loan-requests/{borrowing}/mark-returned', [AdminLoanRequestController::class, 'markReturned'])->name('loan_requests.mark_returned');

        Route::post('/loan-requests/{borrowing}/pay-fine', [AdminLoanRequestController::class, 'payFine'])->name('loan_requests.pay_fine');

        Route::get('/desk', [AdminDeskController::class, 'index'])->name('desk.index');
        Route::post('/desk', [AdminDeskController::class, 'lend'])->name('desk.lend');

        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    });

    Route::prefix('user')->name('user.')->middleware('role:user')->group(function (): void {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        Route::get('/books', [UserBookController::class, 'index'])->name('books.index');
        Route::get('/books/{book}', [UserBookController::class, 'show'])->name('books.show');

        Route::get('/saved', [UserBookListController::class, 'index'])->name('saved.index');
        Route::post('/books/{book}/save', [UserBookListController::class, 'save'])->name('books.save');
        Route::delete('/books/{book}/save', [UserBookListController::class, 'unsave'])->name('books.unsave');
        Route::post('/books/{book}/wait', [UserBookListController::class, 'wait'])->name('books.wait');
        Route::delete('/books/{book}/wait', [UserBookListController::class, 'leave'])->name('books.leave');

        Route::post('/books/{book}/review', [UserReviewController::class, 'store'])->name('books.review');

        Route::get('/loans', [UserLoanController::class, 'index'])->name('loans.index');
        Route::get('/loans/create', [UserLoanController::class, 'create'])->name('loans.create');
        Route::post('/loans', [UserLoanController::class, 'store'])->name('loans.store');
        Route::get('/loans/{borrowing}', [UserLoanController::class, 'show'])->name('loans.show');
        Route::delete('/loans/{borrowing}', [UserLoanController::class, 'destroy'])->name('loans.destroy');
        Route::post('/loans/{borrowing}/renew', [UserLoanController::class, 'renew'])->name('loans.renew');

        Route::get('/profile', [UserProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    });
});
