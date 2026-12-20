<?php

require_once __DIR__ . '/config/library.php';

require_once __DIR__ . '/includes/book-functions.php';

require_once __DIR__ . '/includes/book-repository.php';


/* Page configuration */

$pageTitle = 'Book Catalogue | The Athenæum';

$pageDescription = 'Explore the book collection of
The Athenæum Public Library in Athens.';


/* Retrieve available database options */

$categories = dbGetBookCategories();

$formats = dbGetBookFormats();


/* Sorting options */

$sortOptions = [

    'default' => 'Default order',

    'title_asc' => 'Title: A–Z',

    'title_desc' => 'Title: Z–A',

    'author_asc' => 'Author: A–Z',

    'year_newest' =>
    'Publication year: Newest first',

    'year_oldest' =>
    'Publication year: Oldest first'

];


/* Retrieve user input */

$searchQuery = getQueryValue('q');

$selectedCategory = getQueryValue('category');

$selectedFormat = getQueryValue('format');

$selectedSort = getQueryValue('sort', 'default');


/* Validate filters */

if (!in_array($selectedCategory, $categories, true)) {

    $selectedCategory = '';
}

if (!in_array($selectedFormat, $formats, true)) {

    $selectedFormat = '';
}

if (!array_key_exists($selectedSort, $sortOptions)) {

    $selectedSort = 'default';
}


/* Retrieve matching books directly from MySQL */

$filteredBooks = dbSearchBooks(

    $searchQuery,

    $selectedCategory,

    $selectedFormat,

    $selectedSort

);


/* Dynamic result counts */

$totalBooks = dbCountBooks();

$resultCount = count($filteredBooks);


/* Active filter indicator */

$hasActiveFilters =

    $searchQuery !== '' ||

    $selectedCategory !== '' ||

    $selectedFormat !== '' ||

    $selectedSort !== 'default';

?>



<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/includes/head.php'; ?>

<body>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" tabindex="-1">

        <!-- Catalogue Introduction -->

        <section class="page-hero catalogue-hero"
            aria-labelledby="page-title">

            <div class="container">

                <nav class="breadcrumbs"
                    aria-label="Breadcrumb">

                    <a href="/index.php">Home</a>

                    <i data-lucide="chevron-right"
                        aria-hidden="true"></i>

                    <span aria-current="page">
                        Catalogue
                    </span>

                </nav>

                <div class="page-hero-content">

                    <span class="section-eyebrow">
                        A World Between the Pages
                    </span>

                    <h1 class="page-title" id="page-title">
                        Find your next<br>
                        <em>great story.</em>
                    </h1>

                    <p class="page-description">
                        Explore stories across genres,
                        generations and perspectives.
                        Your next discovery awaits.
                    </p>

                </div>

            </div>

        </section>


        <!-- Catalogue Search & Filters -->

        <section class="catalogue-controls"
            aria-label="Search and filter books">

            <div class="container">

                <form action="/catalogue.php"
                    method="GET"
                    class="catalogue-form"
                    id="catalogueForm">

                    <!-- Search Input -->

                    <div class="catalogue-search-group">

                        <label for="catalogueSearch">
                            Search the Catalogue
                        </label>

                        <div class="catalogue-search-row">

                            <div class="catalogue-search-field">

                                <i data-lucide="search"
                                    aria-hidden="true"></i>

                                <input
                                    type="search"
                                    id="catalogueSearch"
                                    name="q"

                                    placeholder="Search by title, author or ISBN..."

                                    value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>"

                                    maxlength="150">

                            </div>

                            <button type="submit"
                                class="btn btn-primary">

                                Search

                                <i data-lucide="arrow-right"
                                    aria-hidden="true"></i>

                            </button>

                        </div>
                        <div class="catalogue-shortcut-setting" hidden>

                            <label>

                                <input type="checkbox"
                                    id="catalogueShortcut"
                                    checked>

                                Press / to focus search

                            </label>

                        </div>

                    </div>


                    <!-- Filter Controls -->

                    <div class="catalogue-filter-grid">

                        <!-- Category -->

                        <div class="catalogue-form-group">

                            <label for="categoryFilter">
                                Category
                            </label>

                            <select id="categoryFilter"
                                name="category">

                                <option value="">
                                    All Categories
                                </option>

                                <?php foreach ($categories as $category): ?>

                                    <option
                                        value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>"

                                        <?= $selectedCategory === $category
                                            ? 'selected'
                                            : '' ?>>

                                        <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- Format -->

                        <div class="catalogue-form-group">

                            <label for="formatFilter">
                                Format
                            </label>

                            <select id="formatFilter"
                                name="format">

                                <option value="">
                                    All Formats
                                </option>

                                <?php foreach ($formats as $format): ?>

                                    <option
                                        value="<?= htmlspecialchars($format, ENT_QUOTES, 'UTF-8') ?>"

                                        <?= $selectedFormat === $format
                                            ? 'selected'
                                            : '' ?>>

                                        <?= htmlspecialchars($format, ENT_QUOTES, 'UTF-8') ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- Sorting -->

                        <div class="catalogue-form-group">

                            <label for="catalogueSort">
                                Sort By
                            </label>

                            <select id="catalogueSort"
                                name="sort">

                                <?php foreach ($sortOptions as $value => $label): ?>

                                    <option
                                        value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"

                                        <?= $selectedSort === $value
                                            ? 'selected'
                                            : '' ?>>

                                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- Apply Filters -->

                        <div class="catalogue-filter-actions">

                            <button type="submit"
                                class="btn btn-primary">

                                <i data-lucide="sliders-horizontal"
                                    aria-hidden="true"></i>

                                Apply Filters

                            </button>

                        </div>

                    </div>


                    <!-- Active Filters & Reset -->

                    <?php if ($hasActiveFilters): ?>

                        <div class="active-filters">

                            <div class="active-filter-list">

                                <span class="active-filter-label">
                                    Active selection:
                                </span>

                                <?php if ($searchQuery !== ''): ?>

                                    <span class="filter-chip">
                                        Search:
                                        <?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8') ?>
                                    </span>

                                <?php endif; ?>


                                <?php if ($selectedCategory !== ''): ?>

                                    <span class="filter-chip">

                                        <?= htmlspecialchars($selectedCategory, ENT_QUOTES, 'UTF-8') ?>

                                    </span>

                                <?php endif; ?>


                                <?php if ($selectedFormat !== ''): ?>

                                    <span class="filter-chip">

                                        <?= htmlspecialchars($selectedFormat, ENT_QUOTES, 'UTF-8') ?>

                                    </span>

                                <?php endif; ?>


                                <?php if ($selectedSort !== 'default'): ?>

                                    <span class="filter-chip">

                                        <?= htmlspecialchars($sortOptions[$selectedSort], ENT_QUOTES, 'UTF-8') ?>

                                    </span>

                                <?php endif; ?>

                            </div>

                            <a href="/catalogue.php"
                                class="reset-filters">

                                <i data-lucide="rotate-ccw"
                                    aria-hidden="true"></i>

                                Reset Filters

                            </a>

                        </div>

                    <?php endif; ?>

                </form>

            </div>

        </section>



        <!-- Book Collection -->

        <section class="section catalogue-section"
            aria-labelledby="catalogue-title">

            <div class="container">

                <div class="catalogue-heading">

                    <div>

                        <span class="section-eyebrow">
                            Explore Our Collection
                        </span>

                        <h2 class="section-title"
                            id="catalogue-title">

                            The <em>Catalogue.</em>

                        </h2>

                    </div>

                    <p class="catalogue-count">

                        Showing

                        <strong><?= $resultCount ?></strong>

                        of

                        <?= $totalBooks ?>

                        <?= $totalBooks === 1 ? 'book' : 'books' ?>

                    </p>

                </div>


                <!-- Catalogue Books -->


                <?php if ($resultCount === 0): ?>

                    <div class="catalogue-empty-state">

                        <div class="empty-state-icon">

                            <i data-lucide="search-x"
                                aria-hidden="true"></i>

                        </div>

                        <span class="section-eyebrow">
                            A Different Chapter Awaits
                        </span>

                        <h3>No books found.</h3>

                        <p>
                            We couldn't find any books matching
                            your search or selected filters.
                            Try a different keyword or explore
                            our full collection.
                        </p>

                        <a href="/catalogue.php"
                            class="btn btn-primary">

                            Browse All Books

                            <i data-lucide="arrow-right"
                                aria-hidden="true"></i>

                        </a>

                    </div>
                <?php else: ?>




                    <div class="catalogue-grid">

                        <?php foreach ($filteredBooks as $book): ?>

                            <article class="book-card catalogue-book-card">


                                <a href="/book.php?id=<?= (int) $book['id'] ?>"
                                    class="book-cover-wrapper"
                                    aria-label="<?= htmlspecialchars(
                                                    'View details for ' . $book['title'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>">

                                    <img
                                        src="/assets/images/books/<?= htmlspecialchars($book['image'], ENT_QUOTES, 'UTF-8') ?>"

                                        alt="<?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?> book cover"

                                        class="book-cover"

                                        loading="lazy">

                                </a>





                                <div class="book-info">

                                    <span class="book-category">

                                        <?= htmlspecialchars($book['category'], ENT_QUOTES, 'UTF-8') ?>

                                    </span>

                                    <h3 class="book-title">

                                        <a href="/book.php?id=<?= (int) $book['id'] ?>">

                                            <?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?>

                                        </a>


                                    </h3>

                                    <p class="book-author">

                                        <?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?>

                                    </p>


                                    <div class="catalogue-book-meta">

                                        <span>

                                            <?= htmlspecialchars($book['format'], ENT_QUOTES, 'UTF-8') ?>

                                        </span>

                                        <span aria-hidden="true">
                                            &middot;
                                        </span>

                                        <span>

                                            <?= htmlspecialchars($book['language'], ENT_QUOTES, 'UTF-8') ?>

                                        </span>

                                    </div>

                                    <div class="book-availability
                                        <?= $book['is_available']
                                            ? 'availability-available'
                                            : 'availability-unavailable' ?>">

                                        <i data-lucide="<?= $book['is_available']
                                                            ? 'check-circle'
                                                            : 'clock' ?>"
                                            aria-hidden="true"></i>

                                        <span>

                                            <?= $book['is_available']

                                                ? 'Available'

                                                : 'Unavailable' ?>

                                        </span>

                                    </div>
                                    <a href="/book.php?id=<?= (int) $book['id'] ?>"
                                        class="book-details-link">

                                        View Details

                                        <i data-lucide="arrow-right"
                                            aria-hidden="true"></i>

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>

            </div>

        </section>

    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

</body>

</html>