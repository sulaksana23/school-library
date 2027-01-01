<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookWait;
use App\Notifications\BookAvailable;
use Illuminate\Support\Facades\DB;
use Throwable;

class WaitingList
{
    /** Setelah dua hari, giliran dianggap dilewatkan dan anggota berikutnya dikabari. */
    private const TURN_DAYS = 2;

    /** Mengabari sebanyak buku yang tersedia, sesuai urutan antrean. */
    public function notify(Book $book): int
    {
        $waits = DB::transaction(function () use ($book) {
            $stock = (int) Book::query()->lockForUpdate()->whereKey($book->id)->value('stock');
            $queue = BookWait::query()->where('book_id', $book->id);
            $taken = (clone $queue)->where('notified_at', '>', now()->subDays(self::TURN_DAYS))->count();
            $next = (clone $queue)->with(['user', 'book'])->whereNull('notified_at')->orderBy('id')->limit(max(0, $stock - $taken))->get();
            BookWait::query()->whereKey($next->modelKeys())->update(['notified_at' => now()]);

            return $next;
        });

        // Email dikirim setelah halaman tampil, supaya petugas tidak menunggu server email.
        defer(function () use ($waits): void {
            foreach ($waits as $wait) {
                try {
                    $wait->user->notify(new BookAvailable($wait->book));
                } catch (Throwable $exception) {
                    report($exception);
                }
            }
        });

        return $waits->count();
    }

    public function notifyAll(): int
    {
        return Book::query()->where('stock', '>', 0)
            ->whereIn('id', BookWait::query()->select('book_id')->whereNull('notified_at'))
            ->get()->sum(fn (Book $book) => $this->notify($book));
    }
}
