<?php

declare(strict_types=1);

require_once 'vendor/autoload.php';

use App\Models\BookCollection;
use App\Services\CsvReader;
use App\Services\ReportWriter;
use App\Helpers\LibraryHelper;

$books = CsvReader::load('data/books.csv');

$collection = new BookCollection();

foreach ($books as $book) {
    $collection->add($book);
}

echo "<pre>";
echo "All Books:\n\n";
echo $collection;

$availableBooks = array_filter(
    $collection->getBooks(),
    fn($book) => $book->isAvailable()
);

$sortedBooks = LibraryHelper::sortByPrice(
    $availableBooks,
    'asc'
);

ReportWriter::write(
    $sortedBooks,
    'data/report.txt'
);

echo "\n\nReport written successfully.";
echo "</pre>";