<?php

require_once __DIR__ . '/config/library.php';

$pageTitle = 'Accessibility | The Athenæum';

$pageDescription = 'Discover our approach to accessible
and inclusive digital library experiences.';

?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/includes/head.php'; ?>

<body>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" tabindex="-1">

        <!-- Accessibility Introduction -->

        <section class="page-hero legal-hero"
            aria-labelledby="page-title">

            <div class="container">

                <nav class="breadcrumbs"
                    aria-label="Breadcrumb">

                    <a href="/index.php">Home</a>

                    <i data-lucide="chevron-right"
                        aria-hidden="true"></i>

                    <span aria-current="page">
                        Accessibility
                    </span>

                </nav>

                <div class="page-hero-content">

                    <span class="section-eyebrow">
                        Open to Everyone
                    </span>

                    <h1 class="page-title" id="page-title">
                        A library<br>
                        <em>without barriers.</em>
                    </h1>

                    <p class="page-description">
                        Every reader deserves the opportunity
                        to discover, explore and belong.
                        Accessibility is part of that vision.
                    </p>

                </div>

            </div>

        </section>

        <!-- Accessibility Features -->

        <section class="accessibility-overview"
            aria-label="Accessibility features">

            <div class="container accessibility-feature-grid">

                <article class="accessibility-feature">

                    <i data-lucide="keyboard"
                        aria-hidden="true"></i>

                    <h2>Keyboard Navigation</h2>

                    <p>
                        Explore the website using a keyboard
                        instead of a mouse.
                    </p>

                </article>

                <article class="accessibility-feature">

                    <i data-lucide="smartphone"
                        aria-hidden="true"></i>

                    <h2>Responsive Design</h2>

                    <p>
                        Layouts designed to adapt to
                        different screen sizes.
                    </p>

                </article>

                <article class="accessibility-feature">

                    <i data-lucide="eye"
                        aria-hidden="true"></i>

                    <h2>Readable Content</h2>

                    <p>
                        Clear typography, structured content
                        and consistent interface elements.
                    </p>

                </article>

                <article class="accessibility-feature">

                    <i data-lucide="accessibility"
                        aria-hidden="true"></i>

                    <h2>Inclusive Experience</h2>

                    <p>
                        Accessibility considerations built
                        into the website's development.
                    </p>

                </article>

            </div>

        </section>

        <!-- Accessibility Statement -->

        <section class="section legal-section">

            <div class="container legal-grid">

                <!-- Table of Contents -->

                <aside class="legal-sidebar">

                    <nav class="legal-navigation"
                        aria-label="Accessibility contents">

                        <h2>On This Page</h2>

                        <a href="#accessibility-commitment">
                            01 — Our Commitment
                        </a>

                        <a href="#keyboard-navigation">
                            02 — Keyboard Navigation
                        </a>

                        <a href="#visual-accessibility">
                            03 — Visual Accessibility
                        </a>

                        <a href="#assistive-technology">
                            04 — Assistive Technology
                        </a>

                        <a href="#accessibility-limitations">
                            05 — Current Limitations
                        </a>

                        <a href="#ongoing-improvements">
                            06 — Ongoing Improvements
                        </a>

                    </nav>

                    <div class="legal-sidebar-note">

                        <i data-lucide="heart-handshake"
                            aria-hidden="true"></i>

                        <p>
                            Knowledge should be accessible
                            to everyone.
                        </p>

                    </div>

                </aside>

                <div class="legal-content">

                    <div class="legal-notice">

                        <i data-lucide="info"
                            aria-hidden="true"></i>

                        <div>

                            <strong>Development Statement</strong>

                            <p>
                                This website is an academic
                                prototype. Accessibility features
                                are being implemented and evaluated
                                throughout its development.
                                Full accessibility compliance
                                has not yet been verified.
                            </p>

                        </div>

                    </div>

                    <section class="legal-block"
                        id="accessibility-commitment">

                        <span class="legal-number">01</span>

                        <h2>Our Commitment</h2>

                        <p>
                            The Athenæum is designed around
                            the principle that literature,
                            knowledge and learning should
                            be accessible to everyone.
                        </p>

                        <p>
                            Our development approach aims
                            to reduce barriers and provide
                            a clear, welcoming and usable
                            digital experience.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="keyboard-navigation">

                        <span class="legal-number">02</span>

                        <h2>Keyboard Navigation</h2>

                        <p>
                            The website supports standard
                            browser keyboard navigation.
                            Visitors can move between links,
                            buttons and form controls without
                            using a mouse.
                        </p>

                        <div class="legal-table-wrapper">

                            <table class="legal-table keyboard-table">

                                <caption>
                                    Keyboard navigation guide
                                </caption>

                                <thead>

                                    <tr>
                                        <th scope="col">Key</th>
                                        <th scope="col">Function</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>
                                        <th scope="row">
                                            <kbd>Tab</kbd>
                                        </th>
                                        <td>Move to the next focusable element.</td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            <kbd>Shift</kbd> + <kbd>Tab</kbd>
                                        </th>
                                        <td>Move to the previous element.</td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            <kbd>Enter</kbd>
                                        </th>
                                        <td>Activate a focused link or control.</td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            <kbd>Space</kbd>
                                        </th>
                                        <td>Activate supported focused controls.</td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            <kbd>Esc</kbd>
                                        </th>
                                        <td>Close the open mobile navigation.</td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            <kbd>/</kbd>
                                        </th>
                                        <td>
                                            Focus catalogue search
                                            when the shortcut is enabled.
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </section>

                    <section class="legal-block"
                        id="visual-accessibility">

                        <span class="legal-number">03</span>

                        <h2>Visual Accessibility</h2>

                        <p>
                            The visual design aims to support
                            a comfortable reading experience
                            through:
                        </p>

                        <ul>
                            <li>Consistent typography.</li>
                            <li>Responsive page layouts.</li>
                            <li>Visible keyboard focus indicators.</li>
                            <li>Structured headings and paragraphs.</li>
                            <li>Support for reduced-motion preferences.</li>
                        </ul>

                        <p>
                            Visitors can also adjust the zoom
                            level using their browser controls.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="assistive-technology">

                        <span class="legal-number">04</span>

                        <h2>Assistive Technology</h2>

                        <p>
                            Semantic HTML elements, descriptive
                            image alternatives and accessibility
                            attributes are used to improve
                            the interpretation of website content
                            by assistive technologies.
                        </p>

                        <p>
                            Form labels, navigation landmarks
                            and meaningful page headings are
                            intended to make the application
                            easier to navigate.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="accessibility-limitations">

                        <span class="legal-number">05</span>

                        <h2>Current Limitations</h2>

                        <p>
                            As an academic application under
                            development, the website has not
                            undergone a comprehensive independent
                            accessibility audit.
                        </p>

                        <p>
                            The interactive map and externally
                            provided resources may have limitations
                            outside the control of this application.
                        </p>

                        <p>
                            An alternative Get Directions link
                            is provided alongside the map.
                            Library location and opening hours
                            are also available as text.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="ongoing-improvements">

                        <span class="legal-number">06</span>

                        <h2>Ongoing Improvements</h2>

                        <p>
                            Accessibility will continue to be
                            considered as additional features,
                            including user accounts, reservations
                            and administrative tools, are developed.
                        </p>

                        <p>
                            Further testing will include
                            keyboard navigation, responsive
                            layouts, text contrast and form
                            accessibility.
                        </p>

                    </section>

                    <a href="/index.php"
                        class="text-link">

                        <i data-lucide="arrow-left"
                            aria-hidden="true"></i>

                        Return to Homepage

                    </a>

                </div>

            </div>

        </section>

    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

</body>

</html>