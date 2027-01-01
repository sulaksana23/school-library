<?php

namespace App\Notifications;

use App\Models\Book;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookAvailable extends Notification
{
    public function __construct(private readonly Book $book) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->book->title.' sudah tersedia')
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Buku yang Anda tunggu, '.$this->book->title.', sudah bisa dipinjam.')
            ->line('Buku ini tidak disimpan khusus untuk Anda, jadi ajukan pinjaman secepatnya.')
            ->action('Pinjam buku ini', route('user.books.show', $this->book))
            ->salutation('Salam, '.config('library.name'));
    }
}
