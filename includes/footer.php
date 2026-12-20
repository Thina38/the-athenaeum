<?php require_once __DIR__ . '/../config/library.php'; ?>

<!-- Site Footer -->

<footer class="site-footer">

    <div class="container">

        <div class="footer-grid">

            <!-- Brand Information -->

            <div class="footer-brand">

                <a href="/index.php"
                    class="footer-brand-name">

                    The Athenæum

                </a>

                <span class="footer-brand-label">
                    Public Library · Athens
                </span>

                <p class="footer-slogan">
                    <?= htmlspecialchars($library['slogan']) ?>
                </p>

                <p class="footer-description">
                    A contemporary public library dedicated
                    to literature, lifelong learning and
                    community. A place to discover,
                    connect and belong.
                </p>

            </div>


            <!-- Explore Links -->

            <nav class="footer-column"
                aria-label="Explore the library">

                <h2>Explore</h2>

                <a href="/index.php">Home</a>

                <a href="/about.php">
                    About the Library
                </a>

                <a href="/catalogue.php">
                    Our Collection
                </a>

                <a href="/services.php">
                    Spaces &amp; Services
                </a>

            </nav>


            <!-- Membership Links -->

            <nav class="footer-column"
                aria-label="Membership and visitor links">

                <h2>Your Library</h2>

                <?php if (currentUser()): ?>
                    <a href="<?= accountUrl() ?>"><?= accountLabel() ?></a>
                <?php else: ?>
                    <a href="/auth/login.php">Sign In</a>
                <?php endif; ?>

                <a href="/index.php#visit">
                    Plan Your Visit
                </a>

                <a href="/index.php#opening-hours">
                    Opening Hours
                </a>

            </nav>


            <!-- Contact Information -->

            <div class="footer-column">

                <h2>Find Us</h2>

                <div class="footer-contact">

                    <i data-lucide="map-pin"
                        aria-hidden="true"></i>

                    <span>
                        <?= htmlspecialchars($library['location']) ?>
                    </span>

                </div>

                <div class="footer-contact">

                    <i data-lucide="mail"
                        aria-hidden="true"></i>

                    <span>
                        <?= htmlspecialchars($library['email']) ?>
                    </span>

                </div>

                <a href="<?= htmlspecialchars($directionsUrl, ENT_QUOTES, 'UTF-8') ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-directions">

                    Get Directions

                    <i data-lucide="arrow-up-right"
                        aria-hidden="true"></i>

                </a>

            </div>

        </div>


        <!-- Footer Bottom -->

        <div class="footer-bottom">

            <p class="footer-copyright">

                &copy; <?= date('Y') ?> The Athenæum.
                All rights reserved.

            </p>

            <nav class="footer-legal"
                aria-label="Legal information">

                <a href="/privacy.php">
                    Privacy Policy
                </a>

                <button type="button"
                    id="cookieSettingsButton"
                    class="footer-button"
                    disabled>

                    Cookie Settings

                </button>

                <a href="/accessibility.php">
                    Accessibility
                </a>

            </nav>

        </div>

    </div>

</footer>
<?php require __DIR__ . '/cookie-consent.php'; ?>