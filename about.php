<?php

require_once __DIR__ . '/config/library.php';

$pageTitle = 'About the Library | The Athenæum';

$pageDescription = 'Discover the story, philosophy,
architecture and values of The Athenæum Public Library.';

?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/includes/head.php'; ?>

<body>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" tabindex="-1">

        <!-- Inner Page Introduction -->

        <section class="page-hero"
            aria-labelledby="page-title">

            <div class="container">

                <nav class="breadcrumbs"
                    aria-label="Breadcrumb">

                    <a href="/index.php">Home</a>

                    <i data-lucide="chevron-right"
                        aria-hidden="true"></i>

                    <span aria-current="page">
                        About the Library
                    </span>

                </nav>

                <div class="page-hero-content">

                    <span class="section-eyebrow">
                        Our Story. Our Purpose.
                    </span>

                    <h1 class="page-title" id="page-title">
                        Built for curiosity.<br>
                        <em>Designed to belong.</em>
                    </h1>

                    <p class="page-description">
                        A contemporary library rooted in
                        the belief that knowledge, literature
                        and opportunity should belong to everyone.
                    </p>

                </div>

            </div>

        </section>


        <!-- Architectural Banner -->

        <div class="page-image-banner">

            <img
                src="/assets/images/library/exterior.jpg"
                alt="The contemporary timber and glass architecture
                     of The Athenæum Public Library"
                fetchpriority="high">

        </div>


        <!-- Our Philosophy -->

        <section class="section story-section"
            aria-labelledby="philosophy-title">

            <div class="container story-grid">

                <div>

                    <span class="section-eyebrow">
                        01 — Our Philosophy
                    </span>

                    <h2 class="section-title"
                        id="philosophy-title">

                        A library for<br>
                        <em>a changing world.</em>

                    </h2>

                    <div class="section-divider"
                        aria-hidden="true"></div>

                </div>

                <div class="story-copy">

                    <p class="story-lead">
                        We believe a library is more than
                        a collection of books.
                    </p>

                    <p>
                        The Athenæum was envisioned as a
                        welcoming public space where ideas,
                        cultures and generations come together
                        through a shared love of knowledge.
                    </p>

                    <p>
                        Our mission is to make literature and
                        learning accessible, encourage independent
                        discovery and create meaningful connections
                        within our community.
                    </p>

                    <p>
                        Whether you are searching for your next
                        favourite novel, studying for an examination,
                        exploring a new interest or simply looking
                        for a quiet moment, there is a place for
                        you here.
                    </p>

                </div>

            </div>

        </section>


        <!-- Library Mission Statement -->

        <section class="mission-banner"
            aria-labelledby="mission-title">

            <div class="container mission-inner">

                <span class="mission-eyebrow">
                    What We Believe
                </span>

                <h2 id="mission-title">
                    Knowledge is a right,<br>
                    <em>not a privilege.</em>
                </h2>

                <div class="mission-divider"
                    aria-hidden="true"></div>

                <p>
                    Open minds. Open books. Open doors.
                </p>

            </div>

        </section>


        <!-- Architecture -->

        <section class="section architecture-section"
            aria-labelledby="architecture-title">

            <div class="container architecture-grid">

                <figure class="architecture-visual">

                    <img
                        src="/assets/images/library/reading-room.png"
                        alt="A peaceful library reading room
                             with natural light and timber furniture"
                        loading="lazy">

                    <figcaption class="about-caption">

                        <span>02 — A Space for Discovery</span>

                        <span>The Athenæum</span>

                    </figcaption>

                </figure>

                <div class="architecture-content">

                    <span class="section-eyebrow">
                        02 — Our Architecture
                    </span>

                    <h2 class="section-title"
                        id="architecture-title">

                        Inspired by<br>
                        <em>nature.</em>

                    </h2>

                    <div class="section-divider"
                        aria-hidden="true"></div>

                    <p class="story-lead">
                        Architecture that invites you to stay.
                    </p>

                    <p>
                        Natural materials, sweeping wooden forms
                        and generous daylight create an atmosphere
                        of calm, warmth and discovery.
                    </p>

                    <p>
                        Our spaces are thoughtfully designed to
                        balance quiet reflection with shared
                        experiences, connecting the indoor
                        environment with the natural world.
                    </p>

                    <a href="/services.php"
                        class="text-link">

                        Explore Our Spaces

                        <i data-lucide="arrow-right"
                            aria-hidden="true"></i>

                    </a>

                </div>

            </div>

        </section>


        <!-- Guiding Values -->

        <section class="section about-values-section"
            aria-labelledby="values-title">

            <div class="container">

                <div class="about-values-header">

                    <span class="section-eyebrow">
                        The Foundations of Our Library
                    </span>

                    <h2 class="section-title"
                        id="values-title">

                        Our guiding <em>values.</em>

                    </h2>

                </div>

                <div class="about-values-grid">

                    <article class="about-value-card">

                        <i data-lucide="book-open"
                            aria-hidden="true"></i>

                        <h3>Knowledge</h3>

                        <p>
                            Supporting lifelong learning
                            through access to literature,
                            information and new perspectives.
                        </p>

                    </article>

                    <article class="about-value-card">

                        <i data-lucide="users"
                            aria-hidden="true"></i>

                        <h3>Community</h3>

                        <p>
                            Creating a welcoming environment
                            where people of different backgrounds
                            can connect and belong.
                        </p>

                    </article>

                    <article class="about-value-card">

                        <i data-lucide="leaf"
                            aria-hidden="true"></i>

                        <h3>Inspiration</h3>

                        <p>
                            Encouraging imagination, creativity
                            and curiosity in every stage of life.
                        </p>

                    </article>

                </div>

            </div>

        </section>


        <!-- Membership Call to Action -->

        <section class="section page-cta"
            aria-labelledby="membership-title">

            <div class="container">

                <span class="section-eyebrow">
                    Become Part of Our Story
                </span>

                <h2 class="section-title"
                    id="membership-title">

                    Your story <em>starts here.</em>

                </h2>

                <p>
                    Discover new possibilities and become part
                    of a community that shares your curiosity.
                </p>

                <div class="page-cta-actions">

                    <a href="<?= accountUrl() ?>"
                        class="btn btn-accent">

                        <?= accountLabel() ?>

                        <i data-lucide="arrow-right"
                            aria-hidden="true"></i>

                    </a>

                    <a href="/index.php#visit"
                        class="btn btn-outline">

                        Plan Your Visit

                    </a>

                </div>

            </div>

        </section>

    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

</body>

</html>