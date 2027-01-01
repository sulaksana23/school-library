<?php

namespace App\Support;

/** Sampul bergambar untuk buku yang belum punya foto sampul. Hasilnya selalu sama untuk buku yang sama. */
class CoverArt
{
    /** Dasar, dua warna bentuk, dan warna judul. Satu kategori memakai satu palet. */
    private const PALETTES = [
        ['#0f5f3f', '#ffc53d', '#9fd9bd', '#ffffff'],
        ['#c23f27', '#ffd27a', '#7a1f12', '#ffffff'],
        ['#a9d6f0', '#1c4f8c', '#f26b4e', '#12263a'],
        ['#ffc53d', '#d2452b', '#1f4a38', '#2a1c00'],
        ['#5b2a6e', '#f29ac0', '#ffc53d', '#ffffff'],
        ['#1e3f86', '#7fc4ee', '#ff8a5c', '#ffffff'],
    ];

    /** @return array{string, string, string, string} */
    public static function palette(?int $categoryId): array
    {
        return self::PALETTES[($categoryId ?? 0) % count(self::PALETTES)];
    }

    /**
     * Bentuk geometris di separuh bawah sampul berukuran 120 x 160.
     *
     * @return list<array{path: string, color: string}>
     */
    public static function shapes(string $seed, ?int $categoryId): array
    {
        [, $first, $second] = self::palette($categoryId);
        $bytes = array_values(unpack('C*', hash('sha256', $seed, true)));
        $columns = $bytes[30] % 2 === 0 ? 3 : 2;
        $size = intdiv(120, $columns);
        $rows = $columns === 3 ? 2 : 1;
        $shapes = [];

        for ($index = 0; $index < $columns * $rows; $index++) {
            $x = ($index % $columns) * $size;
            $y = 160 - $rows * $size + intdiv($index, $columns) * $size;
            $shapes[] = [
                'path' => self::shape($bytes[$index * 2] % 7, $x, $y, $size),
                'color' => ($index % $columns + intdiv($index, $columns) + $bytes[31]) % 2 === 0 ? $first : $second,
            ];
        }

        return $shapes;
    }

    private static function shape(int $kind, int $x, int $y, int $s): string
    {
        [$right, $bottom, $half] = [$x + $s, $y + $s, $s / 2];

        return match ($kind) {
            0 => "M{$x} {$y}A{$s} {$s} 0 0 1 {$right} {$bottom}H{$x}Z",
            1 => "M{$right} {$y}A{$s} {$s} 0 0 0 {$x} {$bottom}H{$right}Z",
            2 => "M{$x} {$bottom}A{$s} {$s} 0 0 0 {$right} {$y}H{$x}Z",
            3 => "M{$x} {$y}A{$s} {$s} 0 0 0 {$right} {$bottom}V{$y}Z",
            4 => 'M'.$x.' '.($y + $half)."a{$half} {$half} 0 1 0 {$s} 0a{$half} {$half} 0 1 0 -{$s} 0Z",
            5 => "M{$x} {$bottom}A{$half} {$half} 0 0 1 {$right} {$bottom}ZM{$x} ".($y + $half)."A{$half} {$half} 0 0 1 {$right} ".($y + $half).'Z',
            default => "M{$x} {$bottom}L{$right} {$y}V{$bottom}Z",
        };
    }
}
