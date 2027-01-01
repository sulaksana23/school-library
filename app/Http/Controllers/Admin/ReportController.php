<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Support\Csv;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $to] = $this->period($request);
        $loans = $this->loans($from, $to);
        // Waktu bayar disimpan dalam UTC, sedangkan periode memakai tanggal perpustakaan.
        $paid = [Carbon::parse($from, config('library.timezone'))->startOfDay()->utc(), Carbon::parse($to, config('library.timezone'))->endOfDay()->utc()];

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'stats' => [
                'Peminjaman' => (clone $loans)->count(),
                'Anggota yang meminjam' => (clone $loans)->distinct()->count('user_id'),
                'Denda diterima' => 'Rp '.number_format((int) Borrowing::query()->whereBetween('fine_paid_at', $paid)->sum('fine_amount'), 0, ',', '.'),
                'Denda belum dibayar' => 'Rp '.number_format((int) Borrowing::query()->unpaidFine()->sum('fine_amount'), 0, ',', '.'),
            ],
            'popular' => BorrowingDetail::query()
                ->join('books', 'books.id', '=', 'borrowing_details.book_id')
                ->whereIn('borrowing_id', (clone $loans)->select('id'))
                ->groupBy('books.id', 'books.title', 'books.author')
                ->selectRaw('books.title, books.author, sum(borrowing_details.qty) as total')
                ->orderByDesc('total')->orderBy('books.title')->limit(10)->get(),
            'overdue' => Borrowing::query()->with(['user', 'details.book'])->overdue()->orderBy('return_date')->get(),
            'unpaid' => Borrowing::query()->with('user')->unpaidFine()->orderBy('returned_at')->get(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to] = $this->period($request);
        $loans = $this->loans($from, $to)->with(['user', 'details.book'])->orderBy('borrow_date')->orderBy('id');

        return Csv::download("peminjaman-{$from}-{$to}.csv",
            ['Kode', 'Anggota', 'Email', 'Buku', 'Tanggal pinjam', 'Jatuh tempo', 'Dikembalikan', 'Status', 'Denda', 'Denda dibayar'],
            $loans->lazy()->map(fn (Borrowing $loan) => [
                $loan->transaction_code, $loan->user?->name, $loan->user?->email, $loan->details->map(fn ($detail) => $detail->book?->title)->implode('; '),
                $loan->borrow_date->format('Y-m-d'), $loan->return_date->format('Y-m-d'),
                $loan->returned_at?->timezone(config('library.timezone'))->format('Y-m-d'), $loan->statusLabel(), $loan->fine_amount,
                $loan->fine_amount === 0 ? '' : ($loan->fine_paid_at ? 'Ya' : 'Belum'),
            ]));
    }

    /** Buku yang sudah diserahkan dalam periode ini. */
    private function loans(string $from, string $to)
    {
        return Borrowing::query()->whereIn('status', ['borrowed', 'returned'])->whereDate('borrow_date', '>=', $from)->whereDate('borrow_date', '<=', $to);
    }

    /** @return array{string, string} */
    private function period(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
        $today = Borrowing::today();
        $to = $data['to'] ?? $today->toDateString();

        return [$data['from'] ?? min($today->copy()->startOfMonth()->toDateString(), $to), $to];
    }
}
