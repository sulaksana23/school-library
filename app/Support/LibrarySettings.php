<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Aturan yang diubah petugas di halaman Pengaturan. Nilai di .env menjadi bawaannya. */
class LibrarySettings
{
    public const KEYS = ['name', 'loan_days', 'max_books', 'renewal_days', 'max_renewals', 'fine_per_day'];

    public static function apply(): void
    {
        // Perintah seperti migrate harus tetap jalan sebelum tabelnya ada.
        $saved = rescue(fn () => DB::table('settings')->whereIn('key', self::KEYS)->pluck('value', 'key'), collect(), report: false);

        foreach ($saved as $key => $value) {
            config(['library.'.$key => $key === 'name' ? $value : (int) $value]);
        }
    }

    /** @param  array<string, string|int>  $values */
    public static function save(array $values): void
    {
        DB::table('settings')->upsert(
            collect($values)->only(self::KEYS)->map(fn ($value, $key) => ['key' => $key, 'value' => (string) $value])->values()->all(),
            ['key'],
            ['value'],
        );
        self::apply();
    }
}
