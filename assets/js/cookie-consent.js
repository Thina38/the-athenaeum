document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  /* =====================================
       COOKIE CONFIGURATION
       ===================================== */

  const COOKIE_NAME = "athenaeum_consent_v1";

  const COOKIE_DURATION = 180 * 24 * 60 * 60;

  const COOKIE_VERSION = 1;

  /* =====================================
       INTERFACE ELEMENTS
       ===================================== */

  const banner = document.getElementById("cookieBanner");

  const dialog = document.getElementById("cookieDialog");

  const mapPreference = document.getElementById("cookieMapPreference");

  const settingsButton = document.getElementById("cookieSettingsButton");

  const status = document.getElementById("cookieStatus");

  if (!banner || !dialog || !mapPreference) {
    return;
  }

  let currentConsent = null;

  let previousFocus = null;

  /* =====================================
       READ CONSENT COOKIE
       ===================================== */

  function readConsent() {
    try {
      const prefix = COOKIE_NAME + "=";

      const cookie = document.cookie
        .split(";")
        .map((item) => item.trim())
        .find((item) => item.startsWith(prefix));

      if (!cookie) {
        return null;
      }

      const encodedValue = cookie.substring(prefix.length);

      const value = JSON.parse(decodeURIComponent(encodedValue));

      if (
        !value ||
        value.version !== COOKIE_VERSION ||
        typeof value.externalMap !== "boolean"
      ) {
        return null;
      }

      return value;
    } catch (error) {
      return null;
    }
  }

  /* =====================================
       SAVE CONSENT COOKIE
       ===================================== */

  function writeConsent(externalMap) {
    const consent = {
      version: COOKIE_VERSION,
      externalMap: externalMap,
    };

    const encodedValue = encodeURIComponent(JSON.stringify(consent));

    const secureAttribute =
      window.location.protocol === "https:" ? "; Secure" : "";

    try {
      document.cookie =
        COOKIE_NAME +
        "=" +
        encodedValue +
        "; Max-Age=" +
        COOKIE_DURATION +
        "; Path=/" +
        "; SameSite=Lax" +
        secureAttribute;

      const savedConsent = readConsent();

      return savedConsent !== null && savedConsent.externalMap === externalMap;
    } catch (error) {
      return false;
    }
  }

  /* =====================================
       APPLY CONSENT
       ===================================== */

  function applyConsent(consent) {
    const allowed = consent?.externalMap === true;

    document.dispatchEvent(
      new CustomEvent("athenaeum:consent-change", {
        detail: {
          externalMap: allowed,
        },
      }),
    );
  }

  /* =====================================
       OPEN PREFERENCES
       ===================================== */

  function openPreferences() {
    if (dialog.open) {
      return;
    }

    previousFocus = document.activeElement;

    mapPreference.checked = currentConsent?.externalMap === true;

    dialog.showModal();
  }

  /* =====================================
       CLOSE PREFERENCES
       ===================================== */

  function closePreferences() {
    if (dialog.open) {
      dialog.close();
    }
  }

  dialog.addEventListener("close", function () {
    if (
      previousFocus &&
      previousFocus.isConnected &&
      previousFocus.getClientRects().length > 0
    ) {
      previousFocus.focus({
        preventScroll: true,
      });
    } else if (settingsButton) {
      settingsButton.focus({
        preventScroll: true,
      });
    }

    previousFocus = null;
  });

  /* =====================================
       SAVE USER CHOICE
       ===================================== */

  function savePreferences(externalMap) {
    const saved = writeConsent(externalMap);

    currentConsent = {
      version: COOKIE_VERSION,
      externalMap: externalMap,
    };

    banner.hidden = true;

    closePreferences();

    applyConsent(currentConsent);

    if (status) {
      status.textContent = saved
        ? "Your privacy preferences have been saved."
        : "Your preferences apply to this page only. " +
          "Your browser could not save the cookie.";
    }
  }

  /* =====================================
       EVENT LISTENERS
       ===================================== */

  document
    .getElementById("cookieAccept")
    ?.addEventListener("click", function () {
      savePreferences(true);
    });

  document
    .getElementById("cookieReject")
    ?.addEventListener("click", function () {
      savePreferences(false);
    });

  document
    .getElementById("cookieManage")
    ?.addEventListener("click", openPreferences);

  document
    .getElementById("cookieDialogClose")
    ?.addEventListener("click", closePreferences);

  document
    .getElementById("cookieDialogAccept")
    ?.addEventListener("click", function () {
      savePreferences(true);
    });

  document
    .getElementById("cookieDialogReject")
    ?.addEventListener("click", function () {
      savePreferences(false);
    });

  document
    .getElementById("cookieSavePreferences")
    ?.addEventListener("click", function () {
      savePreferences(mapPreference.checked);
    });

  document
    .getElementById("mapPrivacySettings")
    ?.addEventListener("click", openPreferences);

  /* Footer Cookie Settings */

  if (settingsButton) {
    settingsButton.disabled = false;

    settingsButton.addEventListener("click", openPreferences);
  }

  /* =====================================
       INITIALISE CONSENT SYSTEM
       ===================================== */

  currentConsent = readConsent();

  banner.hidden = currentConsent !== null;

  applyConsent(currentConsent);
});
