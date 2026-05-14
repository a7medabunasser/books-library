<?php

namespace App\Files;

use App\Models\Book;

class CsvReader
{
    public static function load(string $path): array
    {
        $books = [];

        // Wrap fopen in an if() to handle missing files gracefully
        if (($handle = fopen($path, "r")) !== FALSE) {
            // Skip the header row
            fgetcsv($handle, 0, ",", "\"", "\\");

            while (($data = fgetcsv($handle, 0, ",", "\"", "\\")) !== FALSE) {
                // Assuming Book constructor takes (id, title, author, price, stock)
                if (count($data) >= 5) {
                    $books[] = new Book((int)$data[0], $data[1], $data[2], (float)$data[3], (int)$data[4]);
                }
            }

            // Always close file handles after reading
            fclose($handle);
        }

        return $books;
    }
}
