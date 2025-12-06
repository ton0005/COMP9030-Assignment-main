document.addEventListener("DOMContentLoaded", function () {
  document.documentElement.style.setProperty("--font", "'Inter', sans-serif");

  import("../../components/navbar/navbar.js")
    .then((mod) => {
      if (mod && typeof mod.initNavbar === "function") mod.initNavbar();
    })
    .catch((e) => console.warn("Failed to load navbar module", e))
    .finally(() => initPage());

  // Main entry: run when the DOM is ready.
  // - Purpose: set up page-level CSS variables, dynamically load shared modules
  //   (navbar) and initialize the page controller.
  // - Side-effects: imports navbar module, calls `initPage` which mutates DOM.
  // - Error modes: import failures are logged; page init still runs.
  async function initPage() {
    let artwork = null;
    try {
      // Get artwork from PHP-injected data instead of fetching JSON
      artwork = window.ARTWORK_DATA || null;
      
      if (!artwork) {
        console.warn("No artwork data available");
      }
    } catch (err) {
      console.warn("Could not load artwork data", err);
    }

    let images = [];
    if (artwork && Array.isArray(artwork.images) && artwork.images.length) {
      const base = (() => {
        const path = window.location.pathname;
        const idx = path.indexOf('/src/cycle3/');
        if (idx !== -1) return path.substring(0, idx + '/src/cycle3/'.length);
        const idx2 = path.indexOf('/cycle3/');
        if (idx2 !== -1) return path.substring(0, idx2 + '/cycle3/'.length);
        return './';
      })();
      images = artwork.images.map((p) => {
        if (!p) return '';
        if (p.startsWith('http') || p.startsWith('/') || p.startsWith('data:')) return p;
        // strip common prefixes
        p = p.replace(/^\/?src\/cycle3\//i, '').replace(/^\/?cycle3\//i, '').replace(/^(?:\.\/)+/, '');
        try {
          return new URL(p, window.location.origin + base).pathname;
        } catch (e) {
          return base + p;
        }
      }).filter(Boolean);
    } else {
      images = ["data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs="];
    }
    let idx = 0;
    const imgEl = document.querySelector(".gallery-image");
    const prevBtn = document.querySelector(".gallery-nav.prev");
    const nextBtn = document.querySelector(".gallery-nav.next");
    const dotsContainer = document.querySelector(".gallery-dots");
    let dots = [];

    function render() {
      imgEl.src = images[idx];
      const hasMultiple = images.length > 1;
      if (prevBtn) prevBtn.style.display = hasMultiple ? "" : "none";
      if (nextBtn) nextBtn.style.display = hasMultiple ? "" : "none";
      if (dotsContainer)
        dotsContainer.style.display = hasMultiple ? "" : "none";
      dots.forEach((d, i) => d.classList.toggle("active", i === idx));
    }

    function buildDots() {
      if (!dotsContainer) return [];
      dotsContainer.innerHTML = "";
      const fragment = document.createDocumentFragment();
      for (let i = 0; i < images.length; i++) {
        const btn = document.createElement("button");
        btn.className = "dot" + (i === 0 ? " active" : "");
        btn.type = "button";
        btn.setAttribute("aria-label", `View image ${i + 1}`);
        fragment.appendChild(btn);
      }
      dotsContainer.appendChild(fragment);
      return Array.from(dotsContainer.querySelectorAll(".dot"));
    }

    if (prevBtn)
      prevBtn.addEventListener("click", () => {
        idx = (idx - 1 + images.length) % images.length;
        render();
      });
    if (nextBtn)
      nextBtn.addEventListener("click", () => {
        idx = (idx + 1) % images.length;
        render();
      });
    dots = buildDots();
    dots.forEach((d, i) =>
      d.addEventListener("click", () => {
        idx = i;
        render();
      })
    );
    if (artwork) {
      const titleEl = document.querySelector(".site-title");
      if (titleEl) titleEl.textContent = artwork.title || "Artwork";
      if (artwork.description) {
        const d = document.getElementById("descText");
        if (d) d.textContent = artwork.description;
      }
      if (artwork.type) {
        const t = document.getElementById("artType");
        if (t) t.textContent = artwork.type;
      }
      if (artwork.period) {
        const p = document.getElementById("estimatedPeriod");
        if (p) p.textContent = artwork.period;
      }
    // Page controller: loads artwork data, builds gallery UI, initializes map
    // behavior, wires footer image fixes and artist-card actions.
    // - Inputs: reads query string `id` to choose artwork and `artworks.json`.
    // - Outputs: updates DOM (title, gallery image, details, map dataset).
    // - Side-effects: network fetch, dynamic script/style injection for Leaflet,
    //   attaches event listeners, registers MutationObserver.
    // - Error modes: fetch errors are caught and logged; defaults are used.
      if (artwork.condition) {
        const c = document.getElementById("conditionNotes");
        if (c) c.textContent = artwork.condition;
      }
      if (artwork.artist) {
        const an = document.querySelector(".artist-name");
        if (an) an.textContent = artwork.artist;
      }
      if (artwork.coords && artwork.coords.lat && artwork.coords.lng) {
        const mapEl = document.getElementById("map");
        if (mapEl) {
          mapEl.dataset.lat = artwork.coords.lat;
          mapEl.dataset.lng = artwork.coords.lng;
        }
      }
    }

    render();
    (function initLeafletOrFallback() {
      const mapEl = document.getElementById("map");
      if (!mapEl) return;
      const lat = parseFloat(mapEl.dataset.lat) || -33.8688;
      const lng = parseFloat(mapEl.dataset.lng) || 151.2093;
      const zoom = 13;

  // Leaflet map init: dynamically load Leaflet if needed, then initialize map view.

      function loadLeaflet() {
        if (window.L) return Promise.resolve(true);
        return new Promise((resolve) => {
          const cssHref = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.css";
          const jsSrc = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";
          const link = document.createElement("link");
          link.rel = "stylesheet";
          link.href = cssHref;
          link.onload = () => {
            const s = document.createElement("script");
            s.src = jsSrc;
            s.defer = true;
            s.onload = () => resolve(Boolean(window.L));
            s.onerror = () => resolve(false);
            document.head.appendChild(s);
          };
          link.onerror = () => resolve(false);
          document.head.appendChild(link);
        });
      }

      loadLeaflet()
        .then((ok) => {
          if (!ok) {
            // Leaflet failed to load — leave the map placeholder as-is.
            return;
          }

          try {
            mapEl.innerHTML = "";
            const container = document.createElement("div");
            container.style.width = "100%";
            container.style.height = "100%";
            mapEl.appendChild(container);

            const map = L.map(container).setView([lat, lng], zoom);
            const tiles = L.tileLayer(
              "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
              {
                maxZoom: 19,
                attribution: "&copy; OpenStreetMap contributors",
              }
            );

            tiles.addTo(map);
            L.marker([lat, lng]).addTo(map);
          } catch (err) {
            // If something goes wrong during map init, do nothing further.
          }
        })
        .catch(() => {
          // Do nothing if dynamic loader rejected — no static fallback.
        });
    })();

    (function observeFooterAndFixLogo() {
      const footerPlaceholder = document.getElementById("footer-placeholder");
      if (!footerPlaceholder) return;

      const fixImgs = (root) => {
        const imgs = root.querySelectorAll("img.footer__logo");
        imgs.forEach((img) => {
          const src = img.getAttribute("src") || "";
          if (!src) return;
          if (src.startsWith("http") || src.startsWith("/")) return;
          try {
            const path = window.location.pathname;
            const idx = path.indexOf("/src/cycle3/");
            const base =
              idx !== -1 ? path.substring(0, idx + "/src/cycle3/".length) : "/";
            const resolved = new URL(src, window.location.origin + base)
              .pathname;
            img.src = resolved;
          } catch (e) {}
        });
      };

      fixImgs(document);

      const mo = new MutationObserver((records) => {
        for (const r of records) {
          for (const node of r.addedNodes) {
            if (!(node instanceof HTMLElement)) continue;
            if (
              node.id === "footer-placeholder" ||
              node.classList.contains("footer")
            ) {
              fixImgs(node);
            } else {
              const footer =
                node.querySelector && node.querySelector(".footer");
              if (footer) fixImgs(footer);
            }
          }
        }
      });

      mo.observe(document.body, { childList: true, subtree: true });
      window.addEventListener("beforeunload", () => mo.disconnect());
    })();

if (artwork) {
  (function artistCardActions(artId) {
    const favBtn = document.getElementById("favArtist");
    const viewBtn = document.getElementById("viewProfile");

    if (viewBtn) {
      // If it's an anchor and already has an href from PHP, leave it.
      // If not, set a relative href to the public profile page.
      const isAnchor = viewBtn.tagName && viewBtn.tagName.toLowerCase() === 'a';
      if (isAnchor) {
        if (!viewBtn.getAttribute('href')) {
          viewBtn.setAttribute('href', `../artist-profile/profile-public.php?id=${encodeURIComponent(artId)}`);
        }
      } else {
        viewBtn.addEventListener("click", () => {
          window.location.href = `../artist-profile/profile-public.php?id=${encodeURIComponent(artId)}`;
        });
      }
    }
  })(artwork.artistId || artwork.id); // ✅ use the actual artist id
}


  }
});
