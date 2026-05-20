<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Book;

class CsvReader
{
    public static function load(string $path): array
    {
        $books = [];

        if (!file_exists($path)) {
            return [];
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            return [];
        }

        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {

            $books[] = new Book(
                intval($row[0]),
                $row[1],
                $row[2],
                floatval($row[3]),
                intval($row[4])
            );
        }

        fclose($handle);

        return $books;
    }
}