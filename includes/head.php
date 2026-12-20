<?php

/**
 * Reusable HTML head component.
 * Provides common metadata, stylesheets
 * and JavaScript libraries.
 */

$pageTitle = $pageTitle ?? 'The Athenæum | Public Library Athens';

$pageDescription = $pageDescription ??
    'The Athenæum Public Library. Where every story belongs.';

$includeMap = $includeMap ?? false;

?>

<head>

    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="/assets/images/branding/favicon.svg">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <meta name="description"
        content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">


    <!-- Global Stylesheet -->

    <link rel="stylesheet"
        href="/assets/css/style.css">


    <!-- Lucide Icons -->

    <script
        src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"
        defer>
    </script>


    <!-- Global JavaScript -->

    <script src="/assets/js/main.js" defer></script>


    <!-- Optional Map JavaScript -->

    <?php if ($includeMap): ?>

        <script src="/assets/js/map.js" defer></script>

    <?php endif; ?>

    <script src="/assets/js/cookie-consent.js" defer></script>

    <!-- Optional Registration Page Stylesheet and JavaScript -->

    <?php if (!empty($isRegistrationPage) || !empty($isSignInPage)): ?>

        <link rel="stylesheet"
            href="/assets/css/registration.css">

        <?php if (!empty($isRegistrationPage)): ?>
            <script src="/assets/js/registration.js" defer></script>
        <?php endif; ?>

    <?php endif; ?>

    <?php if (!empty($isDashboard)): ?>
        <link rel="stylesheet" href="/assets/css/dashboard.css">
    <?php endif; ?>
</head>
