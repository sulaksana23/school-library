<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    /** Status yang masih memakai jatah pinjam anggota. */
    public const ACTIVE = ['pending', 'approved', 'borrowed'];

    public const LABELS = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'borrowed' => 'Dipinjam',
        'returned' => 'Dikembalikan',
    ];

    protected $attributes = ['renewals' => 0, 'fine_amount' => 0];

    protected $fillable = [
        'transaction_code',
        'user_id',
        'borrow_date',
        'return_date',
        'status',
        'notes',
        'approved_by',
        'approved_at',
        'borrowed_at',
        'returned_at',
        'renewals',
        'fine_amount',
        'fine_paid_at',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'return_date' => 'date',
            'approved_at' => 'datetime',
            'borrowed_at' => 'datetime',
            'returned_at' => 'datetime',
            'renewals' => 'integer',
            'fine_amount' => 'integer',
            'fine_paid_at' => 'datetime',
        ];
    }

    /** Hari ini menurut zona waktu perpustakaan, sebagai tanggal tanpa jam. */
    public static function today(): Carbon
    {
        return Carbon::parse(now(config('library.timezone'))->toDateString());
    }

    public function scopeOverdue(Builder $query): void
    {
        $query->where('status', 'borrowed')->whereDate('return_date', '<', self::today()->toDateString());
    }

    public function scopeUnpaidFine(Builder $query): void
    {
        $query->where('fine_amount', '>', 0)->whereNull('fine_paid_at');
    }

    public function lateDays(): int
    {
        return $this->status === 'borrowed' ? max(0, (int) $this->return_date->diffInDays(self::today())) : 0;
    }

    /** Denda berjalan selama buku belum kembali; setelah itu memakai jumlah yang tersimpan. */
    public function currentFine(): int
    {
        return $this->status === 'borrowed'
            ? $this->lateDays() * config('library.fine_per_day') * (int) $this->details->sum('qty')
            : $this->fine_amount;
    }

    public function hasUnpaidFine(): bool
    {
        return $this->fine_amount > 0 && $this->fine_paid_at === null;
    }

    public function canRenew(): bool
    {
        return $this->status === 'borrowed' && $this->lateDays() === 0 && $this->renewals < config('library.max_renewals');
    }

    public function statusLabel(): string
    {
        return $this->lateDays() > 0 ? "Terlambat {$this->lateDays()} hari" : (self::LABELS[$this->status] ?? $this->status);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }
}
