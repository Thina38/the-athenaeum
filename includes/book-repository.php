
<?php

require_once __DIR__ . '/../config/database.php';


/**
 * Execute a catalogue query.
 */

function runBookQuery(
    string $sql,
    array $params = []
): array {
    try {

        $pdo = getPDO();

        $statement = $pdo->prepare($sql);

        $statement->execute($params);

        return $statement->fetchAll();
    } catch (Throwable $e) {

        error_log(
            'Catalogue database error: ' .
                $e->getCode()
        );

        http_response_code(503);

        exit('The catalogue is temporarily unavailable. ' .
            'Please try again later.');
    }
}


/**
 * Convert database values to the types
 * expected by the existing templates.
 */

function normaliseBookRecord(array $book): array
{
    $book['id'] = (int) $book['id'];

    $book['year'] = $book['year'] !== null
        ? (int) $book['year']
        : null;

    $book['pages'] = $book['pages'] !== null
        ? (int) $book['pages']
        : null;

    $book['featured'] = (bool) $book['featured'];

    $book['is_active'] = (bool) $book['is_active'];

    $book['is_available'] = (bool) $book['is_available'];

    $book['description'] =
        $book['description'] ?? '';

    return $book;
}

/**
 * Shared SELECT query for active catalogue books.
 */

function getBookSelectSQL(): string
{
    return "
        SELECT

            b.book_id AS id,

            b.title,

            b.author,

            c.category_name AS category,

            b.isbn,

            b.publication_year AS year,

            b.publisher,

            b.language,

            b.pages,

            b.format,

            b.description,

            b.image,

            b.featured,

            b.is_active,

            CASE

                WHEN b.is_active = 1

                AND NOT EXISTS (

                    SELECT 1

                    FROM reservations AS r

                    WHERE r.book_id = b.book_id

                    AND r.status = 'active'

                    AND r.expires_at > CURRENT_TIMESTAMP

                )

                AND NOT EXISTS (

                    SELECT 1

                    FROM loans AS l

                    WHERE l.book_id = b.book_id

                    AND l.returned_at IS NULL

                )

                THEN 1

                ELSE 0

            END AS is_available

        FROM books AS b

        INNER JOIN categories AS c

            ON b.category_id = c.category_id

        WHERE b.is_active = 1
    ";
}

/**
 * Retrieve all active books.
 */

function dbGetAllBooks(): array
{
    $sql = getBookSelectSQL() .
        ' ORDER BY b.book_id ASC';

    return array_map(
        'normaliseBookRecord',
        runBookQuery($sql)
    );
}


/**
 * Retrieve featured books for the homepage.
 */

function dbGetFeaturedBooks(int $limit = 4): array
{
    $limit = max(1, min($limit, 50));

    $sql = getBookSelectSQL() .

        ' AND b.featured = 1' .

        ' ORDER BY b.book_id ASC' .

        ' LIMIT ' . $limit;

    return array_map(
        'normaliseBookRecord',
        runBookQuery($sql)
    );
}

/**
 * Retrieve one active physical book copy.
 */

function dbFindBookById(int $id): ?array
{
    if ($id < 1) {
        return null;
    }

    $sql = getBookSelectSQL() .

        ' AND b.book_id = :id LIMIT 1';

    $rows = runBookQuery(
        $sql,
        ['id' => $id]
    );

    return isset($rows[0])

        ? normaliseBookRecord($rows[0])

        : null;
}


/**
 * Retrieve related books.
 */

function dbGetRelatedBooks(
    array $currentBook,
    int $limit = 4
): array {
    $limit = max(1, min($limit, 50));

    $sql = getBookSelectSQL() .

        ' AND c.category_name = :category' .

        ' AND b.book_id <> :id' .

        ' ORDER BY b.book_id ASC' .

        ' LIMIT ' . $limit;

    $rows = runBookQuery(

        $sql,

        [

            'category' =>
            $currentBook['category'],

            'id' =>
            $currentBook['id']

        ]

    );

    return array_map(
        'normaliseBookRecord',
        $rows
    );
}

/**
 * Retrieve categories used by active books.
 */

function dbGetBookCategories(): array
{
    $rows = runBookQuery("
        SELECT DISTINCT c.category_name

        FROM categories AS c

        INNER JOIN books AS b
            ON b.category_id = c.category_id

        WHERE b.is_active = 1

        ORDER BY c.category_name ASC
    ");

    return array_column(
        $rows,
        'category_name'
    );
}


/**
 * Retrieve available catalogue formats.
 */

function dbGetBookFormats(): array
{
    $rows = runBookQuery("
        SELECT DISTINCT format

        FROM books

        WHERE is_active = 1

        ORDER BY format ASC
    ");

    return array_column(
        $rows,
        'format'
    );
}


/**
 * Count active catalogue records.
 */

function dbCountBooks(): int
{
    $rows = runBookQuery("
        SELECT COUNT(*) AS total

        FROM books

        WHERE is_active = 1
    ");

    return (int) $rows[0]['total'];
}

/**
 * Search, filter and sort active catalogue books.
 */

function dbSearchBooks(
    string $query = '',
    string $category = '',
    string $format = '',
    string $sort = 'default'
): array {
    $sql = getBookSelectSQL();

    $params = [];


    /* Search */

    $query = trim($query);

    if ($query !== '') {

        /* Escape SQL LIKE wildcard characters */

        $escapedQuery = strtr(
            $query,
            [
                '!' => '!!',
                '%' => '!%',
                '_' => '!_'
            ]
        );

        $sql .= "
            AND CONCAT_WS(
                ' ',
                b.title,
                b.author,
                b.isbn
            ) LIKE :search ESCAPE '!'
        ";

        $params['search'] =
            '%' . $escapedQuery . '%';
    }


    /* Category filter */

    if ($category !== '') {

        $sql .= '
            AND c.category_name = :category
        ';

        $params['category'] = $category;
    }


    /* Format filter */

    if ($format !== '') {

        $sql .= '
            AND b.format = :format
        ';

        $params['format'] = $format;
    }


    /* Allowed sorting expressions */

    $allowedSorts = [

        'default' =>
        'b.book_id ASC',

        'title_asc' =>
        'b.title ASC, b.book_id ASC',

        'title_desc' =>
        'b.title DESC, b.book_id ASC',

        'author_asc' =>
        'b.author ASC, b.book_id ASC',

        'year_newest' =>
        'b.publication_year IS NULL ASC,
             b.publication_year DESC,
             b.book_id ASC',

        'year_oldest' =>
        'b.publication_year IS NULL ASC,
             b.publication_year ASC,
             b.book_id ASC'

    ];


    /* Apply safe sorting */

    $sql .= ' ORDER BY ' .

        ($allowedSorts[$sort]
            ?? $allowedSorts['default']);


    /* Execute query */

    $rows = runBookQuery(
        $sql,
        $params
    );

    return array_map(
        'normaliseBookRecord',
        $rows
    );
}
