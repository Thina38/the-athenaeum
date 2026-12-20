<?php

require_once __DIR__ . '/config/library.php';
require_once __DIR__ . '/includes/library-services.php';

$pageTitle = 'Spaces & Services | The Athenæum';

$pageDescription = 'Explore the reading spaces, book collection
and public library services of The Athenæum in Athens.';

?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/includes/head.php'; ?>

<body>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" tabindex="-1">

        <!-- Page Introduction -->

        <section class="page-hero"
            aria-labelledby="page-title">

            <div class="container">

                <nav class="breadcrumbs"
                    aria-label="Breadcrumb">

                    <a href="/index.php">Home</a>

                    <i data-lucide="chevron-right"
                        aria-hidden="true"></i>

                    <span aria-current="page">
                        Spaces &amp; Services
                    </span>

                </nav>

                <div class="page-hero-content">

                    <span class="section-eyebrow">
                        More Than Books
                    </span>

                    <h1 class="page-title" id="page-title">
                        Space to think.<br>
                        <em>Room to grow.</em>
                    </h1>

                    <p class="page-description">
                        Discover thoughtfully designed spaces
                        and services that make every visit
                        your own.
                    </p>

                </div>

            </div>

        </section>


        <!-- In-page Navigation -->

        <nav class="page-section-nav"
            aria-label="On this page">

            <div class="container section-nav-inner">

                <a href="#our-spaces">Our Spaces</a>

                <a href="#library-services">Library Services</a>

                <a href="#membership">Membership</a>

                <a href="#faq">FAQs</a>

            </div>

        </nav>


        <!-- Physical Library Spaces -->

        <section class="section detailed-spaces-section"
            id="our-spaces"
            aria-labelledby="our-spaces-title">

            <div class="container">

                <div class="spaces-header">

                    <span class="section-eyebrow">
                        A Place for Every Purpose
                    </span>

                    <h2 class="section-title"
                        id="our-spaces-title">

                        Discover <em>our spaces.</em>

                    </h2>

                    <p>
                        From moments of quiet reflection to
                        new discoveries, find an environment
                        that feels right for you.
                    </p>

                </div>


                <!-- Reading Room -->

                <article class="space-detail"
                    id="reading-room">

                    <figure class="space-detail-visual">

                        <img
                            src="/assets/images/library/reading-room.png"
                            alt="A peaceful reading room with natural
                                 light and comfortable seating"
                            loading="lazy">

                    </figure>

                    <div class="space-detail-content">

                        <span class="section-eyebrow">
                            01 — Read &amp; Reflect
                        </span>

                        <h3>The Reading Room</h3>

                        <div class="section-divider"
                            aria-hidden="true"></div>

                        <p>
                            A quiet retreat for readers,
                            thinkers and curious minds.
                            Our reading room is designed
                            to encourage focus and reflection.
                        </p>

                        <p>
                            With comfortable seating,
                            warm natural materials and
                            generous daylight, it offers
                            a peaceful escape from everyday life.
                        </p>

                        <ul class="space-features">

                            <li>
                                <i data-lucide="book-open"
                                    aria-hidden="true"></i>
                                Quiet reading
                            </li>

                            <li>
                                <i data-lucide="sun"
                                    aria-hidden="true"></i>
                                Natural daylight
                            </li>

                            <li>
                                <i data-lucide="armchair"
                                    aria-hidden="true"></i>
                                Comfortable seating
                            </li>

                            <li>
                                <i data-lucide="laptop"
                                    aria-hidden="true"></i>
                                Independent study
                            </li>

                        </ul>

                        <a href="/index.php#opening-hours"
                            class="text-link">

                            View Opening Hours

                            <i data-lucide="arrow-right"
                                aria-hidden="true"></i>

                        </a>

                    </div>

                </article>


                <!-- Book Collection -->

                <article class="space-detail space-detail-reverse"
                    id="book-collection">

                    <figure class="space-detail-visual">

                        <img
                            src="/assets/images/library/collection.jpg"
                            alt="Contemporary timber bookshelves
                                 displaying the library collection"
                            loading="lazy">

                    </figure>

                    <div class="space-detail-content">

                        <span class="section-eyebrow">
                            02 — Explore &amp; Discover
                        </span>

                        <h3>The Book Collection</h3>

                        <div class="section-divider"
                            aria-hidden="true"></div>

                        <p>
                            Every shelf holds the possibility
                            of a new discovery. Explore
                            literature across genres,
                            generations and perspectives.
                        </p>

                        <p>
                            From timeless classics to modern
                            fiction and works of non-fiction,
                            our collection encourages every
                            reader to find their own story.
                        </p>

                        <ul class="space-features">

                            <li>
                                <i data-lucide="library"
                                    aria-hidden="true"></i>
                                Diverse collection
                            </li>

                            <li>
                                <i data-lucide="search"
                                    aria-hidden="true"></i>
                                Catalogue browsing
                            </li>

                            <li>
                                <i data-lucide="bookmark"
                                    aria-hidden="true"></i>
                                Member reservations
                            </li>

                            <li>
                                <i data-lucide="book-open"
                                    aria-hidden="true"></i>
                                Book borrowing
                            </li>

                        </ul>

                        <a href="/catalogue.php"
                            class="text-link">

                            Browse Our Catalogue

                            <i data-lucide="arrow-right"
                                aria-hidden="true"></i>

                        </a>

                    </div>

                </article>

            </div>

        </section>


        <!-- Library Services -->

        <section class="section detailed-services-section"
            id="library-services"
            aria-labelledby="library-services-title">

            <div class="container">

                <div class="collection-header">

                    <div>

                        <span class="section-eyebrow">
                            Made for Your Everyday
                        </span>

                        <h2 class="section-title"
                            id="library-services-title">

                            Services that<br>
                            <em>open doors.</em>

                        </h2>

                    </div>

                    <p class="collection-intro">
                        Whether you are visiting for the first
                        time or becoming a regular reader,
                        discover what your library can offer.
                    </p>

                </div>


                <div class="detailed-services-grid">

                    <?php foreach ($libraryServices as $service): ?>

                        <article class="detailed-service-card">

                            <div class="service-card-top">

                                <i data-lucide="<?= htmlspecialchars($service['icon'], ENT_QUOTES, 'UTF-8') ?>"
                                    aria-hidden="true"></i>

                                <span class="access-label <?= $service['access'] === 'Members' ? 'access-members' : 'access-public' ?>">

                                    <?= htmlspecialchars($service['access'], ENT_QUOTES, 'UTF-8') ?>

                                </span>

                            </div>

                            <h3>
                                <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>
                <div class="services-panel-action">

                    <a href="/services.php" class="btn btn-light-outline">

                        Discover All Our Services

                        <i data-lucide="arrow-right"
                            aria-hidden="true"></i>

                    </a>

                </div>

            </div>

        </section>


        <!-- Membership Section -->

        <section class="membership-banner"
            id="membership"
            aria-labelledby="membership-title">

            <div class="container membership-grid">

                <div>

                    <span class="mission-eyebrow">
                        Your Personal Library
                    </span>

                    <h2 id="membership-title">
                        A library that<br>
                        <em>belongs to you.</em>
                    </h2>

                    <p>
                        Become a member of The Athenæum
                        and discover more ways to explore,
                        read and connect.
                    </p>

                    <div class="membership-actions">

                        <a href="<?= accountUrl() ?>"
                            class="btn btn-accent">

                            <?= accountLabel() ?>

                            <i data-lucide="arrow-right"
                                aria-hidden="true"></i>

                        </a>

                        <?php if (!currentUser()): ?>
                        <a href="/auth/login.php"
                            class="btn btn-light-outline">

                            Sign In

                        </a>
                        <?php endif; ?>

                    </div>

                </div>


                <div class="membership-benefits">

                    <h3>Your Membership Includes</h3>

                    <ul>

                        <li>
                            <i data-lucide="check"
                                aria-hidden="true"></i>
                            Access to book borrowing
                        </li>

                        <li>
                            <i data-lucide="check"
                                aria-hidden="true"></i>
                            Online book reservations
                        </li>

                        <li>
                            <i data-lucide="check"
                                aria-hidden="true"></i>
                            Book availability information
                        </li>

                        <li>
                            <i data-lucide="check"
                                aria-hidden="true"></i>
                            Personal library profile
                        </li>

                        <li>
                            <i data-lucide="check"
                                aria-hidden="true"></i>
                            Personal reservations and loans
                        </li>

                    </ul>

                </div>

            </div>

        </section>


        <!-- Frequently Asked Questions -->

        <section class="section faq-section"
            id="faq"
            aria-labelledby="faq-title">

            <div class="container faq-grid">

                <div class="faq-intro">

                    <span class="section-eyebrow">
                        Frequently Asked Questions
                    </span>

                    <h2 class="section-title"
                        id="faq-title">

                        Good to <em>know.</em>

                    </h2>

                    <div class="section-divider"
                        aria-hidden="true"></div>

                    <p>
                        Everything you need to know before
                        your next visit to The Athenæum.
                    </p>

                    <a href="/index.php#visit"
                        class="text-link">

                        Find Out More

                        <i data-lucide="arrow-right"
                            aria-hidden="true"></i>

                    </a>

                </div>


                <div class="faq-list">

                    <?php foreach ($libraryFAQs as $faq): ?>

                        <details class="faq-item">

                            <summary>

                                <span>
                                    <?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?>
                                </span>

                                <i data-lucide="plus"
                                    class="faq-icon"
                                    aria-hidden="true"></i>

                            </summary>

                            <div class="faq-answer">

                                <p>
                                    <?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8') ?>
                                </p>

                            </div>

                        </details>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>


        <!-- Final Call to Action -->

        <section class="section page-cta services-cta"
            aria-labelledby="visit-cta-title">

            <div class="container">

                <span class="section-eyebrow">
                    We Look Forward to Welcoming You
                </span>

                <h2 class="section-title"
                    id="visit-cta-title">

                    Make yourself <em>at home.</em>

                </h2>

                <p>
                    Plan your next visit and discover a space
                    where every story belongs.
                </p>

                <div class="page-cta-actions">

                    <a href="/index.php#visit"
                        class="btn btn-primary">

                        Plan Your Visit

                        <i data-lucide="arrow-right"
                            aria-hidden="true"></i>

                    </a>

                    <a href="/about.php"
                        class="btn btn-outline">

                        About the Library

                    </a>

                </div>

            </div>

        </section>

    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

</body>

</html>