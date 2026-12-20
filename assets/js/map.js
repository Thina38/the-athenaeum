document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  const mapElement = document.getElementById("libraryMap");

  const placeholder = document.getElementById("mapConsentPlaceholder");

  if (!mapElement || !placeholder) {
    return;
  }

  let map = null;
  let allowed = false;
  let loading = null;

  function loadLeaflet() {
    if (loading) return loading;
    const base = "https://unpkg.com/leaflet@1.9.4/dist/leaflet";
    const css = document.createElement("link");
    css.rel = "stylesheet";
    css.href = base + ".css";
    const script = document.createElement("script");
    script.src = base + ".js";
    loading = Promise.all([css, script].map((element) =>
      new Promise((resolve, reject) => {
        element.onload = resolve;
        element.onerror = reject;
        document.head.append(element);
      })
    )).catch((error) => {
      css.remove();
      script.remove();
      loading = null;
      throw error;
    });
    return loading;
  }

  /* =====================================
       INITIALISE INTERACTIVE MAP
       ===================================== */

  function initialiseMap() {
    if (map !== null) {
      return true;
    }

    if (typeof L === "undefined") {
      return false;
    }

    const latitude = Number(mapElement.dataset.latitude);

    const longitude = Number(mapElement.dataset.longitude);

    const directionsUrl = mapElement.dataset.directions;

    if (
      !mapElement.dataset.latitude ||
      !mapElement.dataset.longitude ||
      !Number.isFinite(latitude) ||
      !Number.isFinite(longitude) ||
      latitude < -90 ||
      latitude > 90 ||
      longitude < -180 ||
      longitude > 180
    ) {
      return false;
    }

    try {
      mapElement.hidden = false;

      mapElement.replaceChildren();

      map = L.map("libraryMap", {
        scrollWheelZoom: false,
      }).setView([latitude, longitude], 16);

      /* OpenStreetMap tile layer */

      L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,

        attribution:
          '&copy; <a href="https://www.openstreetmap.org/copyright">' +
          "OpenStreetMap</a> contributors",
      }).addTo(map);

      /* Custom library marker */

      const libraryIcon = L.divIcon({
        className: "library-marker",

        html: '<div class="library-marker-pin">' + "<span></span>" + "</div>",

        iconSize: [36, 36],

        iconAnchor: [18, 36],
      });

      const marker = L.marker([latitude, longitude], {
        icon: libraryIcon,
        keyboard: true,
        title: "The Athenæum Public Library",
      }).addTo(map);

      marker.bindTooltip("The Athenæum Public Library");

      /* Open external Google Maps directions */

      marker.on("click", function () {
        if (directionsUrl) {
          window.open(directionsUrl, "_blank", "noopener,noreferrer");
        }
      });

      placeholder.hidden = true;

      map.invalidateSize();

      return true;
    } catch (error) {
      removeMap();

      return false;
    }
  }

  /* =====================================
       REMOVE INTERACTIVE MAP
       ===================================== */

  function removeMap() {
    if (map !== null) {
      map.remove();

      map = null;
    }

    mapElement.hidden = true;

    placeholder.hidden = false;
  }

  /* =====================================
       LISTEN FOR PRIVACY PREFERENCES
       ===================================== */

  document.addEventListener("athenaeum:consent-change", async function (event) {
    allowed = event.detail?.externalMap === true;
    if (!allowed) {
      removeMap();
      return;
    }
    try {
      await loadLeaflet();
      if (allowed && !initialiseMap()) removeMap();
    } catch {
      removeMap();
    }
  });
});
