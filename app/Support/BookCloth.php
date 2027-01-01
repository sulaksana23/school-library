<?php

namespace App\Support;

use App\Models\Book;

class BookCloth
{
    private const COLORS = ['bg-cloth-navy', 'bg-cloth-red', 'bg-cloth-green', 'bg-cloth-plum', 'bg-cloth-teal', 'bg-cloth-brown'];

    private const HEIGHTS = ['h-44', 'h-50', 'h-46', 'h-52', 'h-42', 'h-48', 'h-45'];

    /** Buku sekategori memakai warna yang sama, seperti label rak. */
    public static function color(?int $categoryId): string
    {
        return self::COLORS[($categoryId ?? 0) % count(self::COLORS)];
    }

    public static function height(Book $book): string
    {
        return self::HEIGHTS[$book->id % count(self::HEIGHTS)];
    }
}
