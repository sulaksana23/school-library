<?php

namespace App\Notifications;

use App\Models\Borrowing;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoanReminder extends Notification
{
    public function __construct(private readonly Borrowing $loan) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $late = $this->loan->lateDays();
        $mail = (new MailMessage)
            ->subject($late > 0 ? "Buku terlambat {$late} hari" : 'Buku jatuh tempo besok')
            ->greeting('Halo '.$notifiable->name.',')
            ->line($late > 0
                ? "Pinjaman {$this->loan->transaction_code} sudah melewati batas pengembalian {$this->loan->return_date->format('d-m-Y')}."
                : "Pinjaman {$this->loan->transaction_code} harus dikembalikan paling lambat {$this->loan->return_date->format('d-m-Y')}.")
            ->line('Buku: '.$this->loan->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', '));

        $fine = $this->loan->currentFine();
        if ($fine > 0) {
            $mail->line('Denda sampai hari ini: Rp '.number_format($fine, 0, ',', '.'));
        }

        return $mail->action('Lihat pinjaman', route('user.loans.show', $this->loan))->salutation('Salam, '.config('library.name'));
    }
}
