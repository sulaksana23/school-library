<?php

namespace App\Services;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class LoanStatistics
{
    /** Periode di atas ini diringkas per bulan supaya grafiknya tetap terbaca. */
    private const MAX_DAYS = 45;

    private const MAX_MONTHS = 24;

    /**
     * Jumlah buku yang dipinjam per hari atau per bulan, termasuk yang nol.
     *
     * @return Collection<int, array{label: string, short: string, value: int}>
     */
    public function trend(Carbon $from, Carbon $to): Collection
    {
        $daily = $from->diffInDays($to) < self::MAX_DAYS;
        $start = $daily ? $from->copy() : $from->copy()->startOfMonth()->max($to->copy()->startOfMonth()->subMonths(self::MAX_MONTHS - 1));
        $counts = $this->details($daily ? $from : $start->copy()->max($from), $to)
            ->join('borrowings as loans', 'loans.id', '=', 'borrowing_details.borrowing_id')
            ->groupBy('loans.borrow_date')
            ->selectRaw('loans.borrow_date as day, sum(borrowing_details.qty) as total')
            ->get()
            ->groupBy(fn ($row) => substr((string) $row->day, 0, $daily ? 10 : 7))
            ->map(fn (Collection $rows) => (int) $rows->sum('total'));

        $points = collect();
        for ($date = $start; $date->lte($to); $daily ? $date->addDay() : $date->addMonthNoOverflow()) {
            $points->push([
                'label' => $date->locale('id')->translatedFormat($daily ? 'j F Y' : 'F Y'),
                'short' => $date->locale('id')->translatedFormat($daily ? 'j M' : 'M'),
                'value' => $counts->get($date->format($daily ? 'Y-m-d' : 'Y-m'), 0),
            ]);
        }

        return $points;
    }

    /** @return Collection<int, array{label: string, value: int}> */
    public function categories(Carbon $from, Carbon $to): Collection
    {
        return $this->details($from, $to)
            ->join('books', 'books.id', '=', 'borrowing_details.book_id')
            ->leftJoin('categories', 'categories.id', '=', 'books.category_id')
            ->groupBy('categories.id', 'categories.name')
            ->selectRaw('categories.name as name, sum(borrowing_details.qty) as total')
            ->orderByDesc('total')->limit(8)->get()
            ->map(fn ($row) => ['label' => $row->name ?? 'Tanpa kategori', 'value' => (int) $row->total]);
    }

    /** @return Collection<int, array{label: string, note: ?string, value: int}> */
    public function popular(Carbon $from, Carbon $to): Collection
    {
        return $this->details($from, $to)
            ->join('books', 'books.id', '=', 'borrowing_details.book_id')
            ->groupBy('books.id', 'books.title', 'books.author')
            ->selectRaw('books.title as title, books.author as author, sum(borrowing_details.qty) as total')
            ->orderByDesc('total')->orderBy('books.title')->limit(10)->get()
            ->map(fn ($row) => ['label' => $row->title, 'note' => $row->author, 'value' => (int) $row->total]);
    }

    /** Hanya buku yang benar-benar sudah diserahkan. */
    private function details(Carbon $from, Carbon $to): Builder
    {
        return BorrowingDetail::query()->whereIn('borrowing_details.borrowing_id', Borrowing::query()->select('id')
            ->whereIn('status', ['borrowed', 'returned'])
            ->whereDate('borrow_date', '>=', $from->toDateString())
            ->whereDate('borrow_date', '<=', $to->toDateString()));
    }
}
