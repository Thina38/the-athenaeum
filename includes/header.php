<?php
if (!function_exists('currentUser')) {
    http_response_code(404);
    exit;
}

/**
 * Determine the currently requested page.
 */

$currentPage = ltrim($_SERVER['SCRIPT_NAME'] ?? '', '/');
if ($currentPage === '') {
    $currentPage = 'index.php';
}

/**
 * Return whether a navigation link
 * belongs to the current page.
 */
function isCurrentPage(
    string $page,
    string $currentPage
): bool {
    return $page === $currentPage;
}

?>

<!-- Accessibility Skip Link -->

<a href="#main-content" class="skip-link">
    Skip to main content
</a>

<!-- Top Information Bar -->

<div class="top-bar">
    <div class="container top-bar-inner">

        <span>Public Library · Athens, Greece</span>

        <a href="/index.php#visit">
            Opening Hours & Location
        </a>

    </div>
</div>


<!-- Main Header -->

<header class="site-header">

    <div class="container header-inner">

        <!-- Library Logo -->
        <a href="/index.php" class="brand">

            <img
                src="/assets/images/branding/logo.png"
                alt="The Athenæum — Home">

        </a>




        <!-- Mobile Menu Button -->

        <button
            class=" menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="mainNavigation">
            <span></span>
            <span></span>
            <span></span>

            
        </button>


        <!-- Main Navigation -->

        <nav class="main-nav"
            id="mainNavigation"
            aria-label="Main navigation">

            <a href="/index.php"

                class="nav-link <?= isCurrentPage('index.php', $currentPage)
                                    ? 'nav-active' : '' ?>"

                <?= isCurrentPage('index.php', $currentPage)
                    ? 'aria-current="page"' : '' ?>>

                Home

            </a>

            <a href="/about.php"

                class="nav-link <?= isCurrentPage('about.php', $currentPage)
                                    ? 'nav-active' : '' ?>"

                <?= isCurrentPage('about.php', $currentPage)
                    ? 'aria-current="page"' : '' ?>>

                About

            </a>

            <a href="/catalogue.php"

                class="nav-link <?= in_array(
                                    $currentPage,
                                    ['catalogue.php', 'book.php'],
                                    true
                                ) ? 'nav-active' : '' ?>"

                <?= $currentPage === 'catalogue.php'
                    ? 'aria-current="page"' : '' ?>>

                Collection

            </a>

            <a href="/services.php"

                class="nav-link <?= isCurrentPage('services.php', $currentPage)
                                    ? 'nav-active' : '' ?>"

                <?= isCurrentPage('services.php', $currentPage)
                    ? 'aria-current="page"' : '' ?>>

                Services

            </a>

            <!-- Authentication -->

            <div class="nav-auth">
                <?php if (currentUser()): ?>
                    <a class="nav-link" href="<?= accountUrl() ?>"
                       <?= !empty($isDashboard) ? 'aria-current="page"' : '' ?>><?= accountLabel() ?></a>
                    <form method="post" action="/auth/logout.php">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                        <button class="btn btn-accent" type="submit">Sign Out</button>
                    </form>
                <?php else: ?>
                    <a href="/auth/login.php" class="btn btn-accent">Sign In</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>
