<?php

require_once __DIR__ . '/config/library.php';

$pageTitle = 'The Athenæum | Public Library Athens';

$pageDescription = 'Discover The Athenæum Public Library in Athens.
A welcoming space for knowledge, literature and community.';

$includeMap = true;

?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/includes/head.php'; ?>


<body>

    <!-- Reusable Header -->

    <?php require __DIR__ . '/includes/header.php'; ?>


    <main id="main-content" tabindex="-1">

        <!-- Hero Section -->

        <section class="hero" aria-labelledby="hero-title">

            <div class="container hero-inner">

                <div class="hero-content">

                    <span class="hero-eyebrow">
                        A PUBLIC LIBRARY. A SHARED WORLD.
                    </span>

                    <h1 id="hero-title">
                        Where every<br>
                        <em>story belongs.</em>
                    </h1>

                    <p class="hero-description">
                        A welcoming space for curious minds,
                        timeless stories and new discoveries.
                        Explore, connect and find your next chapter.
                    </p>

                    <div class="hero-actions">

                        <a href="/catalogue.php" class="btn btn-accent">
                            Explore the Collection
                            <span aria-hidden="true">&rarr;</span>
                        </a>

                        <a href="#visit" class="btn btn-light-outline">
                            Plan Your Visit
                        </a>

                    </div>

                </div>

            </div>

        </section>

        <!-- Quick Access Section -->

        <section class="quick-access" aria-label="Quick access">

            <div class="container quick-access-grid">

                <!-- Catalogue -->

                <a href="/catalogue.php" class="quick-card">
                    <i data-lucide="book-open" aria-hidden="true"></i>
                    <div class="quick-card-content">
                        <h3>Explore Our Catalogue</h3>
                        <p>Find your next great read.</p>

                    </div>
                    <i data-lucide="arrow-up-right"
                        class="quick-arrow"
                        aria-hidden="true"></i>


                </a>



                <!-- Membership -->

                <a href="<?= accountUrl() ?>" class="quick-card">

                    <i data-lucide="users" aria-hidden="true"></i>

                    <div class="quick-card-content">

                        <h3><?= accountLabel() ?></h3>

                        <p>Your library journey starts here.</p>

                    </div>

                    <i data-lucide="arrow-up-right"
                        class="quick-arrow"
                        aria-hidden="true"></i>

                </a>


                <!-- Opening Hours -->

                <a href="#opening-hours" class="quick-card">

                    <i data-lucide="clock" aria-hidden="true"></i>

                    <div class="quick-card-content">

                        <h3>Opening Hours</h3>

                        <p>Find the perfect time to visit.</p>

                    </div>

                    <i data-lucide="arrow-up-right"
                        class="quick-arrow"
                        aria-hidden="true"></i>

                </a>


                <!-- Location -->

                <a href="#visit" class="quick-card">

                    <i data-lucide="map-pin" aria-hidden="true"></i>

                    <div class="quick-card-content">

                        <h3>Find Us</h3>

                        <p>Your next chapter is closer than you think.</p>

                    </div>

                    <i data-lucide="arrow-up-right"
                        class="quick-arrow"
                        aria-hidden="true"></i>

                </a>

            </div>

        </section>


        <!-- About the Library -->

        <section class="section about-section"
            id="about"
            aria-labelledby="about-title">

            <div class="container">

                <div class="about-grid">

                    <!-- About Content -->

                    <div class="about-content">

                        <span class="section-eyebrow">
                            Welcome to The Athenæum
                        </span>

                        <h2 class="section-title" id="about-title">
                            More than<br>
                            <em>a library.</em>
                        </h2>

                        <div class="section-divider"
                            aria-hidden="true"></div>

                        <p class="about-intro">
                            A place where architecture, literature
                            and community come together.
                        </p>

                        <p>
                            Located in the heart of Athens, The Athenæum
                            is a contemporary public library dedicated
                            to the joy of reading, lifelong learning
                            and the exchange of ideas.
                        </p>

                        <p>
                            From quiet moments of discovery to shared
                            experiences, our spaces are designed to
                            welcome every generation, every curiosity
                            and every story.
                        </p>

                        <a href="/about.php" class="text-link">

                            Discover Our Story

                            <i data-lucide="arrow-right"
                                aria-hidden="true"></i>

                        </a>

                    </div>


                    <!-- Library Photography -->

                    <figure class="about-visual">

                        <div class="about-image-wrapper">

                            <img
                                src="assets/images/library/exterior.jpg"
                                alt="The Athenæum library surrounded by greenery,
                             featuring contemporary timber and glass architecture"
                                loading="lazy"
                                class="about-image">

                        </div>

                        <figcaption class="about-caption">

                            <span>01 — The Athenæum</span>

                            <span>Athens, Greece</span>

                        </figcaption>

                    </figure>

                </div>


                <!-- Library Values -->

                <div class="library-values">

                    <div class="value-item">

                        <i data-lucide="book-open" aria-hidden="true"></i>

                        <div>

                            <h3>Knowledge</h3>

                            <p>Discover. Learn. Grow.</p>

                        </div>

                    </div>


                    <div class="value-item">

                        <i data-lucide="users" aria-hidden="true"></i>

                        <div>

                            <h3>Community</h3>

                            <p>A welcoming space for everyone.</p>

                        </div>

                    </div>


                    <div class="value-item">

                        <i data-lucide="leaf" aria-hidden="true"></i>

                        <div>

                            <h3>Inspiration</h3>

                            <p>Room for curiosity and imagination.</p>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- Featured Collection -->

        <?php require __DIR__ . '/includes/featured-books.php'; ?>

        <section class="section featured-section"
            id="collection"
            aria-labelledby="collection-title">

            <div class="container">

                <!-- Section Heading -->

                <div class="collection-header">

                    <div>

                        <span class="section-eyebrow">
                            Curated for Curious Minds
                        </span>

                        <h2 class="section-title"
                            id="collection-title">

                            Discover your<br>
                            <em>next chapter.</em>

                        </h2>

                    </div>

                    <p class="collection-intro">
                        From timeless classics to modern favourites,
                        explore a thoughtfully selected collection
                        of stories worth getting lost in.
                    </p>

                </div>


                <!-- Featured Books -->

                <div class="books-grid">

                    <?php foreach ($featuredBooks as $book): ?>

                        <article class="book-card">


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


                <!-- Catalogue Button -->

                <div class="collection-footer">

                    <a href="catalogue.php" class="btn btn-primary">

                        Browse the Full Catalogue

                        <i data-lucide="arrow-right"
                            aria-hidden="true"></i>

                    </a>

                </div>

            </div>

        </section>


        <!-- Library Spaces & Services -->

        <section class="section spaces-section"
            id="services"
            aria-labelledby="spaces-title">

            <div class="container">

                <!-- Section Heading -->

                <div class="spaces-header">

                    <span class="section-eyebrow">
                        Spaces Designed for You
                    </span>

                    <h2 class="section-title" id="spaces-title">
                        Find your space.<br>
                        <em>Make it yours.</em>
                    </h2>

                    <p>
                        Thoughtfully designed spaces for reading,
                        learning and connecting. Discover a library
                        that fits every part of your journey.
                    </p>

                </div>


                <!-- Library Spaces -->

                <div class="spaces-grid">

                    <!-- Reading Room -->

                    <article class="space-card">

                        <div class="space-image-wrapper">

                            <img
                                src="assets/images/library/reading-room.png"
                                alt="A sunlit reading room with timber furniture
                             and comfortable seating"
                                class="space-image"
                                loading="lazy">

                        </div>

                        <div class="space-content">

                            <span class="space-number">
                                01 — Read &amp; Reflect
                            </span>

                            <h3>The Reading Room</h3>

                            <p>
                                A quiet retreat for focused reading,
                                independent study and peaceful moments.
                                Settle into a comfortable seat and
                                enjoy a little time to yourself.
                            </p>

                            <a href="/services.php#reading-room" class="text-link">

                                Explore the Space

                                <i data-lucide="arrow-right"
                                    aria-hidden="true"></i>

                            </a>

                        </div>

                    </article>


                    <!-- Book Collection -->

                    <article class="space-card">

                        <div class="space-image-wrapper">

                            <img
                                src="assets/images/library/collection.jpg"
                                alt="The library's extensive collection
                             displayed on contemporary wooden shelves"
                                class="space-image"
                                loading="lazy">

                        </div>

                        <div class="space-content">

                            <span class="space-number">
                                02 — Explore &amp; Discover
                            </span>

                            <h3>Our Book Collection</h3>

                            <p>
                                From beloved classics to contemporary
                                literature, discover new perspectives
                                across a diverse collection created
                                for readers of every generation.
                            </p>

                            <a href="catalogue.php"
                                class="text-link">

                                Discover the Collection

                                <i data-lucide="arrow-right"
                                    aria-hidden="true"></i>

                            </a>

                        </div>

                    </article>

                </div>


                <!-- Library Services -->

                <div class="services-panel">

                    <div class="services-panel-heading">

                        <span class="services-eyebrow">
                            More Ways to Belong
                        </span>

                        <h3>Your library. Your possibilities.</h3>

                    </div>

                    <div class="services-grid">

                        <!-- Borrowing -->

                        <article class="service-item">

                            <i data-lucide="book-open"
                                aria-hidden="true"></i>

                            <h4>Book Borrowing</h4>

                            <p>
                                Become a member, reserve your next
                                read and borrow books from our
                                growing collection.
                            </p>

                        </article>


                        <!-- Study Spaces -->

                        <article class="service-item">

                            <i data-lucide="laptop"
                                aria-hidden="true"></i>

                            <h4>Study Spaces</h4>

                            <p>
                                Find a comfortable environment
                                for focused study, research
                                and lifelong learning.
                            </p>

                        </article>


                        <!-- Community -->

                        <article class="service-item">

                            <i data-lucide="users"
                                aria-hidden="true"></i>

                            <h4>Community</h4>

                            <p>
                                Connect with fellow readers
                                in a welcoming space dedicated
                                to knowledge and shared ideas.
                            </p>

                        </article>

                    </div>

                </div>

            </div>

        </section>


        <!-- Visit Us Section -->

        <section class="section visit-section"
            id="visit"
            aria-labelledby="visit-title">

            <div class="container">

                <div class="visit-grid">

                    <!-- Visit Information -->

                    <div class="visit-content">

                        <span class="section-eyebrow">
                            Your Next Chapter Starts Here
                        </span>

                        <h2 class="section-title" id="visit-title">
                            Come and<br>
                            <em>find us.</em>
                        </h2>

                        <div class="section-divider"
                            aria-hidden="true"></div>

                        <p class="visit-intro">
                            Whether you're stopping by for a quick
                            visit or spending the afternoon with us,
                            our doors are open.
                        </p>


                        <!-- Location -->

                        <div class="visit-info-item">

                            <i data-lucide="map-pin"
                                aria-hidden="true"></i>

                            <div class="visit-info-content">

                                <h3>Our Location</h3>

                                <p>The Athenæum Public Library</p>

                                <p>
                                    <?= htmlspecialchars($library['location']) ?>
                                </p>

                            </div>

                        </div>


                        <!-- Opening Hours -->

                        <div class="visit-info-item"
                            id="opening-hours">

                            <i data-lucide="clock"
                                aria-hidden="true"></i>

                            <div class="visit-info-content">

                                <h3>Opening Hours</h3>

                                <dl class="opening-hours-list">

                                    <?php foreach ($library['opening_hours'] as $day => $hours): ?>

                                        <div class="hours-row">

                                            <dt>
                                                <?= htmlspecialchars($day) ?>
                                            </dt>

                                            <dd class="<?= $hours === 'Closed' ? 'hours-closed' : '' ?>">
                                                <?= htmlspecialchars($hours) ?>
                                            </dd>

                                        </div>

                                    <?php endforeach; ?>

                                </dl>

                            </div>

                        </div>


                        <!-- Contact Information -->

                        <div class="visit-info-item">

                            <i data-lucide="mail"
                                aria-hidden="true"></i>

                            <div class="visit-info-content">

                                <h3>Get in Touch</h3>

                                <p>For general library enquiries.</p>

                                <p>
                                    <?= htmlspecialchars($library['email']) ?>
                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- Interactive Library Map -->

                    <div class="map-panel">

                        <div class="map-heading">

                            <i data-lucide="map"
                                aria-hidden="true"></i>

                            <span>Find The Athenæum</span>

                        </div>


                        <div class="map-consent-placeholder"
                            id="mapConsentPlaceholder">

                            <i data-lucide="map"
                                aria-hidden="true"></i>

                            <h3>Discover our location.</h3>

                            <p>
                                The interactive map uses an external
                                map service. Enable it through your
                                privacy preferences to explore our location.
                            </p>

                            <button type="button"
                                class="btn btn-outline"
                                id="mapPrivacySettings">

                                <i data-lucide="settings"
                                    aria-hidden="true"></i>

                                Manage Map Preferences

                            </button>

                        </div>


                        <div id="libraryMap"
                            role="region"
                            aria-label="Interactive map showing the library location"

                            data-latitude="<?= htmlspecialchars((string) $library['latitude']) ?>"

                            data-longitude="<?= htmlspecialchars((string) $library['longitude']) ?>"

                            data-directions="<?= htmlspecialchars($directionsUrl, ENT_QUOTES, 'UTF-8') ?>">

                            <p class="map-fallback">
                                Loading the library map...
                            </p>

                        </div>

                        <div class="map-footer">

                            <p>
                                Select the map marker or use the button
                                below to get directions to the library.
                            </p>

                            <a href="<?= htmlspecialchars($directionsUrl, ENT_QUOTES, 'UTF-8') ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary">

                                <i data-lucide="navigation"
                                    aria-hidden="true"></i>

                                Get Directions

                                <i data-lucide="arrow-up-right"
                                    aria-hidden="true"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>






    </main>

    <!-- Reusable Footer -->

    <?php require __DIR__ . '/includes/footer.php'; ?>

</body>

</html>