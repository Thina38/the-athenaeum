
<?php

/**
 * Return all books marked as featured.
 *
 * @param array $books Complete book collection.
 * @param int $limit Maximum number of featured books.
 * @return array Featured books.
 */
function getFeaturedBooks(array $books, int $limit = 6): array
{
    $featured = array_filter(
        $books,
        function ($book) {
            return $book['featured'] === true;
        }
    );

    return array_slice($featured, 0, $limit);
}


/**
 * Find a book by its unique ID.
 *
 * @param array $books Complete book collection.
 * @param int $id Book ID.
 * @return array|null Matching book or null.
 */
function findBookById(array $books, int $id): ?array
{
    foreach ($books as $book) {

        if ($book['id'] === $id) {
            return $book;
        }
    }

    return null;
}


/**
 * Return unique book categories
 * in alphabetical order.
 *
 * @param array $books Complete book collection.
 * @return array Book categories.
 */
function getBookCategories(array $books): array
{
    $categories = array_column($books, 'category');

    $categories = array_values(
        array_unique($categories)
    );

    sort($categories);

    return $categories;
}


/**
 * Return unique book formats
 * in alphabetical order.
 *
 * @param array $books Complete book collection.
 * @return array Book formats.
 */
function getBookFormats(array $books): array
{
    $formats = array_column($books, 'format');

    $formats = array_values(
        array_unique($formats)
    );

    sort($formats);

    return $formats;
}


/**
 * Safely retrieve a string from a GET request.
 */
function getQueryValue(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;

    return is_string($value) ? trim($value) : $default;
}


/**
 * Search books by title, author or ISBN.
 */
function searchBooks(array $books, string $query): array
{
    $query = trim($query);

    if ($query === '') {
        return $books;
    }

    $results = array_filter(
        $books,
        function ($book) use ($query) {

            $searchableText =
                $book['title'] . ' ' .
                $book['author'] . ' ' .
                ($book['isbn'] ?? '');

            // Case-insensitive search
            if (function_exists('mb_stripos')) {
                return mb_stripos(
                    $searchableText,
                    $query,
                    0,
                    'UTF-8'
                ) !== false;
            }

            return stripos($searchableText, $query) !== false;
        }
    );

    return array_values($results);
}


/**
 * Filter books by category.
 */
function filterBooksByCategory(
    array $books,
    string $category
): array {
    if ($category === '') {
        return $books;
    }

    return array_values(
        array_filter(
            $books,
            function ($book) use ($category) {
                return $book['category'] === $category;
            }
        )
    );
}


/**
 * Filter books by format.
 */
function filterBooksByFormat(
    array $books,
    string $format
): array {
    if ($format === '') {
        return $books;
    }

    return array_values(
        array_filter(
            $books,
            function ($book) use ($format) {
                return $book['format'] === $format;
            }
        )
    );
}


/**
 * Sort books using the selected order.
 */
function sortBooks(array $books, string $sort): array
{
    usort($books, function ($a, $b) use ($sort) {

        $comparison = 0;

        switch ($sort) {

            case 'title_asc':
                $comparison = strcasecmp(
                    $a['title'],
                    $b['title']
                );
                break;

            case 'title_desc':
                $comparison = strcasecmp(
                    $b['title'],
                    $a['title']
                );
                break;

            case 'author_asc':
                $comparison = strcasecmp(
                    $a['author'],
                    $b['author']
                );
                break;

            case 'year_newest':
            case 'year_oldest':

                $yearA = $a['year'] ?? null;
                $yearB = $b['year'] ?? null;

                // Place unknown publication years last
                if ($yearA === null && $yearB !== null) {
                    return 1;
                }

                if ($yearB === null && $yearA !== null) {
                    return -1;
                }

                if ($yearA !== null && $yearB !== null) {

                    $comparison = $sort === 'year_newest'
                        ? $yearB <=> $yearA
                        : $yearA <=> $yearB;
                }

                break;

            default:
                return $a['id'] <=> $b['id'];
        }

        // Stable ordering when values are equal
        return $comparison !== 0
            ? $comparison
            : $a['id'] <=> $b['id'];
    });

    return $books;
}


/**
 * Return books belonging to the same category.
 * Exclude the currently selected book.
 */
function getRelatedBooks(
    array $books,
    array $currentBook,
    int $limit = 4
): array {
    $relatedBooks = array_filter(
        $books,
        function ($book) use ($currentBook) {

            return $book['id'] !== $currentBook['id']
                && $book['category'] === $currentBook['category'];
        }
    );

    return array_slice(
        array_values($relatedBooks),
        0,
        $limit
    );
}
