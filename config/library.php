<?php

return [
    // Nilai selain zona waktu bisa diganti petugas di halaman Pengaturan.
    'name' => env('LIBRARY_NAME', 'Perpustakaan'),

    // Tanggal pinjam dan jatuh tempo mengikuti zona waktu perpustakaan; waktu lain tetap UTC.
    'timezone' => env('LIBRARY_TIMEZONE', 'Asia/Jakarta'),

    'loan_days' => (int) env('LIBRARY_LOAN_DAYS', 7),

    // Jumlah buku yang boleh diajukan atau dipinjam satu anggota pada saat yang sama.
    'max_books' => (int) env('LIBRARY_MAX_BOOKS', 5),

    'renewal_days' => (int) env('LIBRARY_RENEWAL_DAYS', 7),
    'max_renewals' => (int) env('LIBRARY_MAX_RENEWALS', 1),

    // Rupiah per buku per hari terlambat. 0 berarti tanpa denda.
    'fine_per_day' => (int) env('LIBRARY_FINE_PER_DAY', 1000),
];
