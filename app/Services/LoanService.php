<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\User;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function __construct(private readonly TransactionCodeService $codes) {}

    /** @param  list<int>  $bookIds */
    public function request(User $member, array $bookIds, ?string $notes): Borrowing
    {
        $bookIds = array_values(array_unique(array_map('intval', $bookIds)));

        return DB::transaction(function () use ($member, $bookIds, $notes): Borrowing {
            // Mengunci anggota supaya dua pengajuan bersamaan tidak melewati batas.
            User::query()->whereKey($member->id)->lockForUpdate()->first();
            $this->ensureMayBorrow($member);

            $books = Book::query()->whereIn('id', $bookIds)->get();
            if ($books->count() !== count($bookIds) || $books->contains(fn (Book $book) => $book->stock < 1)) {
                $this->fail('Ada buku yang stoknya habis. Silakan pilih buku lain.');
            }

            $titles = $books->pluck('title');
            if ($titles->unique()->count() !== $titles->count()) {
                $this->fail('Dalam 1 pengajuan, Anda tidak boleh memilih judul buku yang sama.');
            }

            $active = $this->activeTitles($member);
            if ($titles->intersect($active)->isNotEmpty()) {
                $this->fail('Anda masih memiliki pinjaman aktif dengan judul yang sama.');
            }

            $limit = config('library.max_books');
            if ($active->count() + $titles->count() > $limit) {
                $this->fail("Batas pinjam {$limit} buku. Saat ini Anda mengajukan atau meminjam {$active->count()} buku.");
            }

            $code = $this->codes->generate();
            while (Borrowing::query()->where('transaction_code', $code)->exists()) {
                $code = $this->codes->generate();
            }

            $loan = Borrowing::query()->create([
                'transaction_code' => $code,
                'user_id' => $member->id,
                'borrow_date' => Borrowing::today()->toDateString(),
                'return_date' => Borrowing::today()->addDays(config('library.loan_days'))->toDateString(),
                'status' => 'pending',
                'notes' => $notes,
            ]);
            foreach ($bookIds as $bookId) {
                $loan->details()->create(['book_id' => $bookId, 'qty' => 1]);
            }

            return $loan;
        });
    }

    /** Masa pinjam dihitung sejak buku diserahkan, bukan sejak diajukan. */
    public function handOver(Borrowing $loan): void
    {
        $this->change($loan, 'approved', 'Pengajuan harus disetujui sebelum buku diserahkan.', function (Borrowing $loan): void {
            foreach ($loan->details as $detail) {
                $book = Book::query()->lockForUpdate()->findOrFail($detail->book_id);
                if ($book->stock < $detail->qty) {
                    $this->fail('Stok buku '.$book->title.' tidak cukup.');
                }
                $book->decrement('stock', $detail->qty);
            }

            $loan->update([
                'status' => 'borrowed',
                'borrow_date' => Borrowing::today()->toDateString(),
                'return_date' => Borrowing::today()->addDays(config('library.loan_days'))->toDateString(),
                'borrowed_at' => now(),
            ]);
        });
    }

    public function returnBooks(Borrowing $loan): Borrowing
    {
        return $this->change($loan, 'borrowed', 'Hanya pinjaman yang sedang berjalan yang bisa dikembalikan.', function (Borrowing $loan): void {
            foreach ($loan->details as $detail) {
                Book::query()->lockForUpdate()->findOrFail($detail->book_id)->increment('stock', $detail->qty);
            }

            $loan->update(['fine_amount' => $loan->currentFine(), 'status' => 'returned', 'returned_at' => now()]);
        });
    }

    public function renew(Borrowing $loan): Borrowing
    {
        return $this->change($loan, 'borrowed', 'Hanya pinjaman yang sedang berjalan yang bisa diperpanjang.', function (Borrowing $loan): void {
            if ($loan->renewals >= config('library.max_renewals')) {
                $this->fail('Pinjaman ini sudah mencapai batas perpanjangan.');
            }
            $this->ensureMayBorrow($loan->user);

            $loan->update([
                'renewals' => $loan->renewals + 1,
                'return_date' => $loan->return_date->addDays(config('library.renewal_days'))->toDateString(),
            ]);
        });
    }

    public function payFine(Borrowing $loan): void
    {
        $this->change($loan, 'returned', 'Denda dihitung saat buku dikembalikan.', function (Borrowing $loan): void {
            if (! $loan->hasUnpaidFine()) {
                $this->fail('Tidak ada denda yang perlu dibayar untuk transaksi ini.');
            }
            $loan->update(['fine_paid_at' => now()]);
        });
    }

    /** Alasan anggota belum boleh meminjam, atau null bila boleh. */
    public function blockedReason(User $member): ?string
    {
        $loans = Borrowing::query()->where('user_id', $member->id);

        return match (true) {
            (clone $loans)->overdue()->exists() => 'Kembalikan dulu buku yang terlambat sebelum meminjam atau memperpanjang.',
            (clone $loans)->unpaidFine()->exists() => 'Lunasi dulu denda Anda di perpustakaan sebelum meminjam atau memperpanjang.',
            default => null,
        };
    }

    /** @return Collection<int, string> */
    public function activeTitles(User $member): Collection
    {
        return BorrowingDetail::query()
            ->join('borrowings', 'borrowings.id', '=', 'borrowing_details.borrowing_id')
            ->join('books', 'books.id', '=', 'borrowing_details.book_id')
            ->where('borrowings.user_id', $member->id)
            ->whereIn('borrowings.status', Borrowing::ACTIVE)
            ->pluck('books.title');
    }

    private function ensureMayBorrow(User $member): void
    {
        $reason = $this->blockedReason($member);
        if ($reason !== null) {
            $this->fail($reason);
        }
    }

    /** Status dibaca ulang dengan kunci, supaya klik ganda tidak mengubah stok dua kali. */
    private function change(Borrowing $loan, string $expected, string $message, Closure $apply): Borrowing
    {
        return DB::transaction(function () use ($loan, $expected, $message, $apply): Borrowing {
            $locked = Borrowing::query()->with(['details', 'user'])->lockForUpdate()->findOrFail($loan->id);
            if ($locked->status !== $expected) {
                $this->fail($message);
            }
            $apply($locked);

            return $locked;
        });
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['loan' => $message]);
    }
}
