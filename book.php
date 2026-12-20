<?php

require_once __DIR__ . '/config/library.php';

require_once __DIR__ . '/includes/book-repository.php';

/* Retrieve and validate the requested book ID */

$bookId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1
        ]
    ]
);


/* Find the requested book */

$currentBook = null;

if (is_int($bookId)) {

    $currentBook = dbFindBookById($bookId);
}


/* Configure the page */

if ($currentBook === null) {

    http_response_code(404);

    $pageTitle = 'Book Not Found | The Athenæum';

    $pageDescription = 'The requested book could not be found.';

    $relatedBooks = [];
} else {

    $pageTitle = $currentBook['title'] . ' | The Athenæum';

    $pageDescription = $currentBook['description'];

    $relatedBooks = dbGetRelatedBooks(
        $currentBook,
        4
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/includes/head.php'; ?>

<body>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" tabindex="-1">

        <?php if ($currentBook === null): ?>


            <!-- Book Not Found -->

            <section class="book-not-found"
                aria-labelledby="not-found-title">

                <div class="container">

                    <div class="not-found-content">

                        <div class="empty-state-icon">

                            <i data-lucide="book-x"
                                aria-hidden="true"></i>

                        </div>

                        <span class="section-eyebrow">
                            Error 404
                        </span>

                        <h1 id="not-found-title">
                            This chapter<br>
                            <em>could not be found.</em>
                        </h1>

                        <p>
                            The book you are looking for may
                            no longer be part of our collection,
                            or the requested link is incorrect.
                        </p>

                        <a href="/catalogue.php"
                            class="btn btn-primary">

                            Return to Catalogue

                            <i data-lucide="arrow-right"
                                aria-hidden="true"></i>

                        </a>

                    </div>

                </div>

            </section>


        <?php else: ?>


            <!-- Individual Book Overview -->

            <section class="book-detail-section"
                aria-labelledby="book-detail-title">

                <div class="container">


                    <!-- Breadcrumb Navigation -->

                    <nav class="breadcrumbs"
                        aria-label="Breadcrumb">

                        <a href="/index.php">Home</a>

                        <i data-lucide="chevron-right"
                            aria-hidden="true"></i>

                        <a href="/catalogue.php">
                            Catalogue
                        </a>

                        <i data-lucide="chevron-right"
                            aria-hidden="true"></i>

                        <span aria-current="page">

                            <?= htmlspecialchars($currentBook['title'], ENT_QUOTES, 'UTF-8') ?>

                        </span>

                    </nav>


                    <div class="book-detail-grid">


                        <!-- Book Cover -->

                        <figure class="book-detail-visual">

                            <div class="book-detail-cover-wrapper">

                                <img
                                    src="/assets/images/books/<?= htmlspecialchars($currentBook['image'], ENT_QUOTES, 'UTF-8') ?>"

                                    alt="<?= htmlspecialchars($currentBook['title'], ENT_QUOTES, 'UTF-8') ?> book cover"

                                    class="book-detail-cover"

                                    fetchpriority="high">

                            </div>

                            <figcaption class="book-detail-caption">

                                <span>
                                    The Athenæum Collection
                                </span>

                                <span>
                                    Ref. <?= str_pad(
                                                (string) $currentBook['id'],
                                                4,
                                                '0',
                                                STR_PAD_LEFT
                                            ) ?>
                                </span>

                            </figcaption>

                        </figure>


                        <!-- Main Book Information -->

                        <div class="book-detail-content">

                            <a class="book-detail-category"
                                href="/catalogue.php?<?= htmlspecialchars(
                                                            http_build_query([
                                                                'category' => $currentBook['category']
                                                            ]),
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>">

                                <?= htmlspecialchars($currentBook['category'], ENT_QUOTES, 'UTF-8') ?>

                            </a>


                            <h1 id="book-detail-title"
                                class="book-detail-title">

                                <?= htmlspecialchars($currentBook['title'], ENT_QUOTES, 'UTF-8') ?>

                            </h1>


                            <p class="book-detail-author">

                                by

                                <a href="/catalogue.php?<?= htmlspecialchars(
                                                            http_build_query([
                                                                'q' => $currentBook['author']
                                                            ]),
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>">

                                    <?= htmlspecialchars($currentBook['author'], ENT_QUOTES, 'UTF-8') ?>

                                </a>

                            </p>


                            <div class="section-divider"
                                aria-hidden="true"></div>


                            <!-- Quick Metadata -->

                            <div class="book-quick-meta">

                                <span>

                                    <i data-lucide="book-open"
                                        aria-hidden="true"></i>

                                    <?= htmlspecialchars($currentBook['format'], ENT_QUOTES, 'UTF-8') ?>

                                </span>

                                <span>

                                    <i data-lucide="globe"
                                        aria-hidden="true"></i>

                                    <?= htmlspecialchars($currentBook['language'], ENT_QUOTES, 'UTF-8') ?>

                                </span>


                                <?php if (!empty($currentBook['pages'])): ?>

                                    <span>

                                        <i data-lucide="file-text"
                                            aria-hidden="true"></i>

                                        <?= (int) $currentBook['pages'] ?> pages

                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- Membership & Reservation Preview -->

                            <div class="book-reservation-panel">

                                <div class="reservation-panel-heading">

                                    <i data-lucide="bookmark"
                                        aria-hidden="true"></i>

                                    <h2>Borrow this book</h2>

                                </div>


                                <div class="book-availability
                                    <?= $currentBook['is_available']
                                        ? 'availability-available'
                                        : 'availability-unavailable' ?>">

                                    <i data-lucide="<?= $currentBook['is_available']
                                                        ? 'check-circle'
                                                        : 'clock' ?>"
                                        aria-hidden="true"></i>

                                    <span>

                                        <?= $currentBook['is_available']

                                            ? 'Available'

                                            : 'Currently unavailable' ?>

                                    </span>

                                </div>


                                <p>
                                    Book reservations and borrowing
                                    are available to registered
                                    library members.
                                </p>


                                <?php if (!$currentBook['is_available']): ?>
                                    <p class="reservation-note">This copy is reserved or on loan.</p>
                                <?php elseif (!currentUser()): ?>
                                    <a class="btn btn-primary" href="/auth/login.php?book=<?= (int)$bookId ?>">Sign In to Reserve</a>
                                <?php elseif (currentUser()['role'] === 'member'): ?>
                                    <?php require_once __DIR__.'/includes/circulation.php'; ?>
                                    <form method="post" action="/member/index.php">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="action" value="reserve">
                                        <input type="hidden" name="book_id" value="<?= (int)$bookId ?>">
                                        <button class="btn btn-primary" type="submit">
                                            <i data-lucide="bookmark" aria-hidden="true"></i>Reserve book
                                        </button>
                                    </form>
                                    <p class="reservation-note">Collect within <?= HOLD_DAYS ?> days.</p>
                                <?php else: ?>
                                    <a class="btn btn-primary" href="/admin/index.php?view=loans">Manage loans</a>
                                <?php endif; ?>

                            </div>


                            <!-- Back to Catalogue -->

                            <a href="/catalogue.php"
                                class="book-back-link">

                                <i data-lucide="arrow-left"
                                    aria-hidden="true"></i>

                                Back to Catalogue

                            </a>

                        </div>

                    </div>

                </div>

            </section>


            <!-- Description & Bibliographic Information -->

            <section class="book-information-section"
                aria-labelledby="book-description-title">

                <div class="container book-information-grid">


                    <!-- Book Description -->

                    <div class="book-description">

                        <span class="section-eyebrow">
                            Between the Pages
                        </span>

                        <h2 class="section-title"
                            id="book-description-title">

                            About <em>this book.</em>

                        </h2>

                        <div class="section-divider"
                            aria-hidden="true"></div>

                        <p>

                            <?= nl2br(
                                htmlspecialchars(
                                    $currentBook['description'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                )
                            ) ?>

                        </p>

                    </div>


                    <!-- Bibliographic Information -->

                    <aside class="book-metadata-panel"
                        aria-labelledby="metadata-title">

                        <h2 id="metadata-title">
                            Book Information
                        </h2>

                        <?php

                        $metadata = [
                            'Author' => $currentBook['author'],
                            'Category' => $currentBook['category'],
                            'ISBN' => $currentBook['isbn'] ?? null,
                            'First published' => $currentBook['year'] ?? null,
                            'Publisher' => $currentBook['publisher'] ?? null,
                            'Language' => $currentBook['language'],
                            'Pages' => $currentBook['pages'] ?? null,
                            'Format' => $currentBook['format']
                        ];

                        ?>

                        <dl class="book-metadata-list">

                            <?php foreach ($metadata as $label => $value): ?>

                                <div class="book-metadata-row">

                                    <dt>

                                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>

                                    </dt>

                                    <dd>

                                        <?= htmlspecialchars(
                                            $value !== null && $value !== ''
                                                ? (string) $value
                                                : 'Not specified',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </dd>

                                </div>

                            <?php endforeach; ?>

                        </dl>

                    </aside>

                </div>

            </section>


            <!-- Related Books -->

            <?php if (!empty($relatedBooks)): ?>

                <section class="related-books-section"
                    aria-labelledby="related-books-title">

                    <div class="container">

                        <div class="collection-header">

                            <div>

                                <span class="section-eyebrow">
                                    Continue Your Discovery
                                </span>

                                <h2 class="section-title"
                                    id="related-books-title">

                                    You may also <em>enjoy.</em>

                                </h2>

                            </div>

                            <p class="collection-intro">
                                Explore more stories from
                                the same category and find
                                your next great read.
                            </p>

                        </div>


                        <div class="catalogue-grid">

                            <?php foreach ($relatedBooks as $book): ?>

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

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </section>

            <?php endif; ?>


        <?php endif; ?>

    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

</body>

</html>