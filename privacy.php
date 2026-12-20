<?php

require_once __DIR__ . '/config/library.php';

$pageTitle = 'Privacy Policy | The Athenæum';

$pageDescription = 'Learn about privacy, personal information
and cookies at The Athenæum Public Library.';

?>

<!DOCTYPE html>
<html lang="en">

<?php require __DIR__ . '/includes/head.php'; ?>

<body>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main-content" tabindex="-1">

        <!-- Privacy Page Introduction -->

        <section class="page-hero legal-hero"
            aria-labelledby="page-title">

            <div class="container">

                <nav class="breadcrumbs"
                    aria-label="Breadcrumb">

                    <a href="/index.php">Home</a>

                    <i data-lucide="chevron-right"
                        aria-hidden="true"></i>

                    <span aria-current="page">
                        Privacy Policy
                    </span>

                </nav>

                <div class="page-hero-content">

                    <span class="section-eyebrow">
                        Transparency &amp; Trust
                    </span>

                    <h1 class="page-title" id="page-title">
                        Your privacy<br>
                        <em>matters.</em>
                    </h1>

                    <p class="page-description">
                        Understand how information is handled
                        and how privacy is considered throughout
                        your library experience.
                    </p>

                </div>

            </div>

        </section>

        <!-- Privacy Content -->

        <section class="section legal-section">

            <div class="container legal-grid">

                <!-- Table of Contents -->

                <aside class="legal-sidebar">

                    <nav class="legal-navigation"
                        aria-label="Privacy policy contents">

                        <h2>On This Page</h2>

                        <a href="#privacy-introduction">
                            01 — Introduction
                        </a>

                        <a href="#personal-information">
                            02 — Personal Information
                        </a>

                        <a href="#information-use">
                            03 — Use of Information
                        </a>

                        <a href="#cookies">
                            04 — Cookies
                        </a>

                        <a href="#data-security">
                            05 — Data Security
                        </a>

                        <a href="#external-services">
                            06 — External Services
                        </a>

                        <a href="#privacy-choices">
                            07 — Your Privacy Choices
                        </a>

                        <a href="#privacy-contact">
                            08 — Contact
                        </a>

                    </nav>

                    <div class="legal-sidebar-note">

                        <i data-lucide="shield-check"
                            aria-hidden="true"></i>

                        <p>
                            Privacy is an important part
                            of a responsible digital library.
                        </p>

                    </div>

                </aside>

                <!-- Main Privacy Document -->

                <div class="legal-content">

                    <div class="legal-notice">

                        <i data-lucide="info"
                            aria-hidden="true"></i>

                        <div>

                            <strong>Educational Project</strong>

                            <p>
                                The Athenæum is a fictional
                                public library developed as
                                an academic web application.
                                Some account and data-management
                                features are still under development.
                                Please do not enter sensitive
                                or real personal information
                                during prototype testing.
                            </p>

                        </div>

                    </div>

                    <section class="legal-block"
                        id="privacy-introduction">

                        <span class="legal-number">01</span>

                        <h2>Introduction</h2>

                        <p>
                            The Athenæum is designed to provide
                            a welcoming online environment for
                            discovering books, exploring library
                            services and accessing information.
                        </p>

                        <p>
                            This page explains the privacy
                            considerations associated with
                            the current prototype and its
                            membership features.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="personal-information">

                        <span class="legal-number">02</span>

                        <h2>Personal Information</h2>

                        <p>
                            Visitors can currently browse the
                            public website and book catalogue
                            without creating an account.
                        </p>

                        <p>
                            Account registration requires the following information.
                        </p>

                        <ul>
                            <li>First name and surname.</li>
                            <li>Username and email address.</li>
                            <li>Account password, stored as a secure hash.</li>
                            <li>Assigned library membership role.</li>
                        </ul>

                        <p>
                            Registration codes verify the selected account type.
                            Members can review their own reservations and borrowing records.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="information-use">

                        <span class="legal-number">03</span>

                        <h2>Use of Information</h2>

                        <p>
                            Once implemented, membership
                            information will support the
                            following library functions:
                        </p>

                        <ul>
                            <li>Account registration and authentication.</li>
                            <li>Management of library membership.</li>
                            <li>Book reservations and borrowing.</li>
                            <li>Management of returns and overdue loans.</li>
                            <li>Access to personal library records.</li>
                        </ul>

                    </section>


                    <section class="legal-block"
                        id="cookies">

                        <span class="legal-number">04</span>

                        <h2>Cookies &amp; Privacy Preferences</h2>

                        <p>
                            The Athenæum uses a first-party cookie
                            to remember your privacy preferences.
                            Optional external map services are
                            disabled until you choose to enable them.
                        </p>

                        <p>
                            You can accept optional services,
                            continue with essential cookies only,
                            or customise your preferences.
                        </p>

                        <div class="legal-table-wrapper">

                            <table class="legal-table">

                                <caption>
                                    Website cookies and services
                                </caption>

                                <thead>

                                    <tr>
                                        <th scope="col">Cookie / Service</th>
                                        <th scope="col">Purpose</th>
                                        <th scope="col">Duration / Status</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>
                                        <th scope="row">
                                            athenaeum_consent_v1
                                        </th>
                                        <td>
                                            Stores privacy preferences.
                                        </td>
                                        <td>
                                            180 days
                                        </td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            Authentication session
                                        </th>
                                        <td>
                                            Maintains account authentication.
                                        </td>
                                        <td>
                                            Browser session
                                        </td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            Remember Me
                                        </th>
                                        <td>
                                            Keeps you signed in on this device until you sign out or the token expires.
                                        </td>
                                        <td>
                                            Optional, up to 30 days
                                        </td>
                                    </tr>

                                    <tr>
                                        <th scope="row">
                                            External map service
                                        </th>
                                        <td>
                                            Displays the interactive
                                            OpenStreetMap map.
                                        </td>
                                        <td>
                                            Optional
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <p>
                            The current prototype does not use advertising
                            cookies or analytics tracking.
                        </p>

                        <p>
                            You can change or withdraw your permission
                            for optional map services at any time using
                            the Cookie Settings button in the footer.
                        </p>

                        <p>
                            Withdrawing permission prevents subsequent
                            automatic map loading but does not reverse
                            information already transmitted to an external
                            service.
                        </p>

                        <p>
                            Other externally hosted resources, including
                            fonts and interface libraries, may still load
                            to support the website's presentation.
                        </p>

                        <p>
                            OpenStreetMap map tiles are loaded only when
                            external map services are enabled through the
                            privacy preferences. The separate Google Maps
                            directions link opens an external website
                            when selected by the visitor.
                        </p>

                    </section>


                    <section class="legal-block"
                        id="data-security">

                        <span class="legal-number">05</span>

                        <h2>Data Security</h2>

                        <p>
                            The application uses security measures
                            intended to protect account
                            information and restrict access
                            to authorised users.
                        </p>

                        <ul>
                            <li>Password hashing.</li>
                            <li>Server-side input validation.</li>
                            <li>Role-based access control.</li>
                            <li>Protected authentication sessions.</li>
                            <li>Controlled database access.</li>
                        </ul>


                    </section>

                    <section class="legal-block"
                        id="external-services">

                        <span class="legal-number">06</span>

                        <h2>External Services</h2>

                        <p>
                            The website uses external resources
                            to support its visual presentation
                            and interactive functionality.
                        </p>

                        <ul>
                            <li>Google Fonts — typography.</li>
                            <li>Lucide — interface icons.</li>
                            <li>Leaflet — interactive map library.</li>
                            <li>OpenStreetMap — map tiles.</li>
                            <li>Google Maps — external directions.</li>
                            <li>unpkg — delivery of external libraries.</li>
                        </ul>

                        <p>
                            Loading externally hosted resources
                            may involve sending technical information,
                            such as an IP address, to the relevant
                            service provider.
                        </p>

                        <p>
                            External services are subject to
                            their own privacy practices.
                            Google Maps may request location
                            access when providing directions.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="privacy-choices">

                        <span class="legal-number">07</span>

                        <h2>Your Privacy Choices</h2>

                        <p>
                            Visitors can browse the public
                            catalogue without registering
                            for a library account.
                        </p>

                        <p>
                            Browser settings can be used to
                            manage stored cookies and website
                            permissions, including location access.
                        </p>

                        <p>
                            This prototype is intended for
                            academic demonstration rather than
                            the processing of real membership data.
                        </p>

                    </section>

                    <section class="legal-block"
                        id="privacy-contact">

                        <span class="legal-number">08</span>

                        <h2>Contact</h2>

                        <p>
                            The Athenæum is a fictional
                            library created for an academic
                            software development project.
                        </p>

                        <p>
                            The contact details displayed on
                            the website are demonstration
                            information and do not represent
                            an operational public library.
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