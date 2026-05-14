<?php

declare(strict_types=1);

namespace App\Helpers;

class LibraryHelper
{

    /*
     * Remove spaces from the start and the end with using trim()
     * and replace multiple internal spaces with a single space using preg_replace() 
     * and convert title case using strtolower().
     */
    public static function formatTitle(string $title): string
    {
        $formattedTitle = preg_replace('/\s+/', ' ', trim($title));
        return ucwords(strtolower($formattedTitle));
    }

    /**
     * Filter books by author (case-insensitive by standardizing the case of letters).
     * Resets indices using array_values().
     */
    public static function filterByAuthor(array $books, string $author): array
    {
        $filtered = array_filter($books, function ($book) use ($author) {
            return strtolower($book->author) === strtolower($author);
        });

        return array_values($filtered);
    }

    /**
     * Sort books by price using usort with spaceship operator <=>.
     */
    public static function sortByPrice(array $books, string $dir = 'asc'): array
    {
        usort($books, function ($a, $b) use ($dir) {
            if ($dir === 'desc') {
                return $b->price <=> $a->price;
            }
            return $a->price <=> $b->price;
        });

        return $books;
    }

    /**
     * Calculate the total value (price * stock) of all books.
     * Uses array_reduce instead of a foreach loop.
     */
    public static function totalValue(array $books): float
    {
        return array_reduce($books, function ($total, $book) {
            return $total + ($book->price * $book->stock);
        }, 0.0);
    }

    /**
     * Search books where keyword appears in title or author (case-insensitive by standardizing the case of letters).
     */
    public static function searchByKeyword(array $books, string $word): array
    {
        $keyword = strtolower($word);
        $results = array_filter($books, function ($book) use ($keyword) {
            return str_contains(strtolower($book->title), $keyword) || str_contains(strtolower($book->author), $keyword);
        });

        return array_values($results);
    }
}
