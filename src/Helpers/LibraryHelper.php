<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Book;

class LibraryHelper
{
    public static function formatTitle(string $title): string
    {
        $title = trim($title);

        $title = preg_replace('/\s+/', ' ', $title);

        return ucwords($title);
    }

    public static function filterByAuthor(array $books, string $author): array
    {
        return array_values(
            array_filter(
                $books,
                fn(Book $book) =>
                    strtolower($book->author) === strtolower($author)
            )
        );
    }

    public static function sortByPrice(array $books, string $dir = 'asc'): array
    {
        usort($books, function (Book $a, Book $b) use ($dir) {
            return $dir === 'desc'
                ? $b->price <=> $a->price
                : $a->price <=> $b->price;
        });

        return $books;
    }

    public static function totalValue(array $books): float
    {
        return array_reduce(
            $books,
            fn(float $sum, Book $book) =>
                $sum + ($book->price * $book->stock),
            0
        );
    }

    public static function searchByKeyword(array $books, string $kw): array
    {
        $kw = strtolower($kw);

        return array_values(
            array_filter(
                $books,
                fn(Book $book) =>
                    str_contains(strtolower($book->title), $kw) ||
                    str_contains(strtolower($book->author), $kw)
            )
        );
    }
}