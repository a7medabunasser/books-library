<?php

namespace App\Files;

use App\Helpers\LibraryHelper;

class ReportWriter
{
    public static function write(array $books, string $path): void
    {
        $handle = fopen($path, "w");

        if ($handle) {
            foreach ($books as $book) {
                // Write the getSummary() of each book on a new line
                fwrite($handle, $book->getSummary() . PHP_EOL);
            }
            $total = LibraryHelper::totalValue($books);
            fwrite($handle, "Total value: $" . number_format($total, 2) . PHP_EOL);
            fclose($handle);
        }
    }
}
