<?php
require_once __DIR__ . "/vendor/autoload.php";

use App\Helpers\LibraryHelper;
use App\Models\Book;
use App\Models\BookCollection;
use App\Files\CsvReader;
use App\Files\ReportWriter;


$inputPath = __DIR__ . '/data/books.csv';
$outputPath = __DIR__ . '/data/report.txt';


$book1 = new Book(1, "The Great Gatsby", "F. Scott Fitzgerald", 1925, 5);
$book2 = new Book(2, "The   Road", "George Orwell", 1948, 3);

$format = LibraryHelper::formatTitle($book2->title);

$books = new BookCollection();
$books->add($book1);
$books->add($book2);

echo $book1->getCreatedAt() . "\n"; // Accessing createdAt from the trait
echo $book1->getSummary() . "\n";
echo $format . "\n";
echo "-----------------------------------------------------------------\n";
echo $books->count() . " books in collection\n";
echo $books . "\n"; // Using __toString()'


// 1. Load data
$myBooks = CsvReader::load($inputPath);

// 2. Filter and Sort using LibraryHelper
// Example: Filter out of stock books and sort by price
$total = LibraryHelper::totalValue($myBooks);
$sortedBooks = LibraryHelper::sortByPrice($myBooks);

// 3. Write report
ReportWriter::write($sortedBooks, $outputPath);

echo "Process complete. Report written to: " . $outputPath;
