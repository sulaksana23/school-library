<?php

namespace App\Console\Commands;

use App\Models\Borrowing;
use App\Notifications\LoanReminder;
use App\Services\WaitingList;
use Illuminate\Console\Command;
use Throwable;

class SendLoanReminders extends Command
{
    protected $signature = 'library:remind';

    protected $description = 'Mengirim email untuk pinjaman yang jatuh tempo besok atau terlambat 1, 3, dan 7 hari';

    public function handle(WaitingList $waitingList): int
    {
        $dates = array_map(fn (int $days) => Borrowing::today()->addDays($days)->toDateString(), [1, -1, -3, -7]);
        $sent = $failed = 0;

        $loans = Borrowing::query()->with(['user', 'details.book'])->where('status', 'borrowed')
            ->where(function ($query) use ($dates): void {
                foreach ($dates as $date) {
                    $query->orWhereDate('return_date', $date);
                }
            })->get();
        foreach ($loans as $loan) {
            try {
                $loan->user->notify(new LoanReminder($loan));
                $sent++;
            } catch (Throwable $exception) {
                report($exception);
                $failed++;
            }
        }

        $waiting = $waitingList->notifyAll();

        $this->info("{$sent} pengingat terkirim, {$failed} gagal. {$waiting} anggota di antrean dikabari.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
