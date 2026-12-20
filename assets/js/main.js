/* =========================================
   THE ATHENAEUM
   Global JavaScript
   ========================================= */

document.addEventListener("DOMContentLoaded", function () {
  /* Initialize Lucide Icons */

  if (typeof lucide !== "undefined") {
    lucide.createIcons();
  }

 
    /* =====================================
       RESPONSIVE MOBILE NAVIGATION
       ===================================== */

    const menuToggle =
        document.getElementById("menuToggle");

    const mainNavigation =
        document.getElementById("mainNavigation");

    const mobileViewport =
        window.matchMedia("(max-width: 1150px)");

    if (menuToggle && mainNavigation) {

        function isMenuOpen() {

            return menuToggle.getAttribute(
                "aria-expanded"
            ) === "true";

        }


        function setMenuState(open) {

            const shouldOpen =
                open && mobileViewport.matches;

            mainNavigation.classList.toggle(
                "is-open",
                shouldOpen
            );

            menuToggle.setAttribute(
                "aria-expanded",
                String(shouldOpen)
            );

            menuToggle.setAttribute(
                "aria-label",
                shouldOpen
                    ? "Close navigation menu"
                    : "Open navigation menu"
            );

        }


        /* Toggle navigation */

        menuToggle.addEventListener("click", function () {

            setMenuState(!isMenuOpen());

        });


        /* Close when a navigation link is selected */

        mainNavigation.addEventListener("click", function (event) {

            const link = event.target.closest("a");

            if (link && mobileViewport.matches) {

                setMenuState(false);

                menuToggle.focus({
                    preventScroll: true
                });

            }

        });


        /* Close when clicking outside */

        document.addEventListener("click", function (event) {

            if (
                isMenuOpen() &&
                !mainNavigation.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {

                setMenuState(false);

            }

        });


        /* Close with Escape */

        document.addEventListener("keydown", function (event) {

            if (
                event.key === "Escape" &&
                isMenuOpen()
            ) {

                setMenuState(false);

                menuToggle.focus();

            }

        });


        /* Close when keyboard focus leaves navigation */

        document.addEventListener("focusin", function (event) {

            if (
                isMenuOpen() &&
                !mainNavigation.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {

                setMenuState(false);

            }

        });


        /* Reset navigation on viewport changes */

        mobileViewport.addEventListener("change", function (event) {

            const focusWasInNavigation =
                mainNavigation.contains(document.activeElement);

            const focusWasOnToggle =
                document.activeElement === menuToggle;

            setMenuState(false);

            if (event.matches && focusWasInNavigation) {

                menuToggle.focus();

            } else if (!event.matches && focusWasOnToggle) {

                mainNavigation.querySelector("a")?.focus();

            }

        });


        /* Initialise navigation */

        setMenuState(false);

    }


  /* Catalogue Search Keyboard Shortcut */

  const catalogueSearch = document.getElementById("catalogueSearch");

  if (catalogueSearch) {
    const catalogueShortcut = document.getElementById("catalogueShortcut");

    const shortcutSetting = document.querySelector(
      ".catalogue-shortcut-setting",
    );

    if (shortcutSetting && catalogueShortcut) {
      shortcutSetting.hidden = false;
    }
    document.addEventListener("keydown", function (event) {
      const activeElement = document.activeElement;

      const isTyping =
        activeElement &&
        (activeElement.matches("input, textarea, select") ||
          activeElement.isContentEditable);

      if (
        catalogueShortcut?.checked &&
        event.key === "/" &&
        !event.ctrlKey &&
        !event.altKey &&
        !event.metaKey &&
        !event.shiftKey &&
        !isTyping
      ) {
        event.preventDefault();

        catalogueSearch.focus();
      }
    });
  }
});
