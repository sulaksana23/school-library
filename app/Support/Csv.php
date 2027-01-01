<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

class Csv
{
    /** @param  iterable<array<int, string|int|null>>  $rows */
    public static function download(string $filename, array $header, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\u{FEFF}"); // supaya Excel membaca UTF-8
            fputcsv($output, $header, escape: '');
            foreach ($rows as $row) {
                fputcsv($output, array_map(self::safe(...), $row), escape: '');
            }
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Excel menjalankan sel yang diawali tanda ini sebagai rumus. */
    private static function safe(string|int|null $value): string|int|null
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }
}
