<!-- =====================================
     COOKIE CONSENT BANNER
     ===================================== -->

<aside class="cookie-banner"
    id="cookieBanner"
    aria-labelledby="cookieBannerTitle"
    hidden>

    <div class="cookie-banner-heading">

        <i data-lucide="cookie"
            aria-hidden="true"></i>

        <h2 id="cookieBannerTitle">
            Your privacy matters.
        </h2>

    </div>

    <p>
        We use essential cookies to remember your
        privacy choices. Optional external map services
        are enabled only with your permission.
    </p>

    <a href="/privacy.php#cookies"
        class="cookie-policy-link">

        Read our Privacy Policy

    </a>

    <div class="cookie-banner-actions">

        <button type="button"
            class="btn btn-outline"
            id="cookieReject">

            Essential Only

        </button>

        <button type="button"
            class="btn btn-outline"
            id="cookieAccept">

            Accept All

        </button>

    </div>

    <button type="button"
        class="cookie-manage-button"
        id="cookieManage">

        <i data-lucide="settings"
            aria-hidden="true"></i>

        Manage Preferences

    </button>

</aside>


<!-- =====================================
     COOKIE PREFERENCES DIALOG
     ===================================== -->

<dialog class="cookie-dialog"
    id="cookieDialog"
    aria-labelledby="cookieDialogTitle">

    <div class="cookie-dialog-inner">

        <div class="cookie-dialog-heading">

            <div>

                <span class="section-eyebrow">
                    Your Privacy. Your Choice.
                </span>

                <h2 id="cookieDialogTitle">
                    Privacy Preferences
                </h2>

            </div>

            <button type="button"
                class="cookie-dialog-close"
                id="cookieDialogClose"
                aria-label="Close privacy preferences"
                autofocus>

                <i data-lucide="x"
                    aria-hidden="true"></i>

            </button>

        </div>

        <p class="cookie-dialog-intro">
            Choose which optional services you wish
            to enable. You can change your preferences
            at any time using Cookie Settings.
        </p>


        <!-- Essential Cookies -->

        <div class="cookie-preference">

            <div>

                <h3>Essential Cookies</h3>

                <p>
                    Required to remember your privacy
                    choices and support essential
                    website functionality.
                </p>

            </div>

            <span class="cookie-always-active">
                Always active
            </span>

        </div>


        <!-- Optional External Map -->

        <div class="cookie-preference">

            <div>

                <label for="cookieMapPreference">
                    External Map Services
                </label>

                <p id="cookieMapDescription">
                    Allows the interactive OpenStreetMap
                    map to load. This may share technical
                    information, such as your IP address,
                    with the external map provider.
                </p>

            </div>

            <input type="checkbox"
                class="cookie-preference-toggle"
                id="cookieMapPreference"
                aria-describedby="cookieMapDescription">

        </div>


        <div class="cookie-dialog-actions">

            <button type="button"
                class="btn btn-outline"
                id="cookieDialogReject">

                Essential Only

            </button>

            <button type="button"
                class="btn btn-outline"
                id="cookieDialogAccept">

                Accept All

            </button>

            <button type="button"
                class="btn btn-primary cookie-save-button"
                id="cookieSavePreferences">

                Save Preferences

            </button>

        </div>

        <a href="/privacy.php#cookies"
            class="cookie-policy-link">

            Learn more about privacy and cookies

        </a>

    </div>

</dialog>


<!-- Accessible status messages -->

<p id="cookieStatus"
    class="cookie-status"
    role="status"></p>