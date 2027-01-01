<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookWait extends Model
{
    protected $fillable = ['user_id', 'book_id', 'notified_at'];

    protected function casts(): array
    {
        return ['notified_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /** Urutan di antara anggota yang belum dikabari, mulai dari 1. */
    public function position(): int
    {
        return self::query()->where('book_id', $this->book_id)->whereNull('notified_at')->where('id', '<=', $this->id)->count();
    }
}
