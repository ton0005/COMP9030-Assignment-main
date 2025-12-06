function deriveRegion(coords) {
    if (!coords || typeof coords.lat !== 'number') return 'other';
    const lat = coords.lat;
    const lng = coords.lng || 0;
    if (lat <= -10 && lat >= -25 && lng >= 129 && lng <= 138) return 'nt';
    if (lng < 129 && lat <= -12 && lat >= -35) return 'wa';
    if (lng >= 129 && lng <= 141 && lat < -26) return 'sa';
    if (lng > 141 || (lat < -28 && lat > -38 && lng >= 140)) return 'nsw';
    if (lat > -28 && lat < -10 && lng >= 138) return 'qld';
    if (lat < -36 && lat > -39) return 'vic';
    if (lat < -40) return 'tas';
    return 'other';
}

const CATEGORY_COLORS = {
  "Ancient Art": "ancient",
  "Contemporary Public Art": "contemporary",
  "Art by Specific Indigenous Nation": "nation",
  "Other": "uncategorised"
};

/* -------------------------
   Colors / styles used on map
   Keep these consistent with legend icons
   ------------------------- */
const EXACT_COLOR = "#2b6cb0";     // marker main color
const LOCALITY_COLOR = "#f6ad55";  // orange
const REGION_COLOR = "#f56565";    // red
const OTHER_COLOR = "#7ff565ff";    // red

/* -------------------------
   Helpers to create SVG data URIs for icons
   We use these both for map icons and legend images
   ------------------------- */
function svgPinDataUrl(fill = EXACT_COLOR, size = 28, stroke = "#1f2937") {
  // simple pin shape with inner white circle
  const height = Math.round(size * 1.6);
  const svg = `
    <svg xmlns='http://www.w3.org/2000/svg' width='${size}' height='${height}' viewBox='0 0 32 48'>
      <path d='M16 0C9.5 0 5 4.8 5 11.2c0 10.9 10.9 23.6 10.9 23.6S26.9 22.1 26.9 11.2C26.9 4.8 22.5 0 16 0z'
            fill='${fill}' stroke='${stroke}' stroke-width='1.5' />
      <circle cx='16' cy='13' r='4.8' fill='white' />
    </svg>
  `.trim();
  return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`;
}

function svgCircleDataUrl(size = 28, fill = LOCALITY_COLOR, stroke = "#333") {
  const svg = `
    <svg xmlns='http://www.w3.org/2000/svg' width='${size}' height='${size}' viewBox='0 0 ${size} ${size}'>
      <circle cx='${size/2}' cy='${size/2}' r='${(size/2)-1}' fill='${fill}' stroke='${stroke}' stroke-width='1'/>
    </svg>
  `.trim();
  return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`;
}

/* -------------------------
   Create Leaflet icons (so we can reuse the same icon URL)
   ------------------------- */
const exactIcon = L.icon({
  iconUrl: svgPinDataUrl(EXACT_COLOR),
  iconSize: [28, 45],
  iconAnchor: [14, 45],
  popupAnchor: [0, -40],
});

const // small circle images (used in legend/labels)
  localityCircleImg = svgCircleDataUrl(28, LOCALITY_COLOR, "#b45309"),
  regionCircleImg = svgCircleDataUrl(28, REGION_COLOR, "#7f1d1d");

/* -------------------------
   Map and layer groups
   ------------------------- */
let map;
const layerGroups = {}; // category => L.layerGroup()

let artData = []; // global


document.addEventListener("DOMContentLoaded", () => {
  fetch('/src/cycle2/shared/assets/artworks.json')
    .then(res => res.json())
    .then(data => {
  artData = (data || []).map(a => {
    // Use period directly from the JSON, fallback to 'Other'
    let periodCategory = a.period || 'Other';

    // Ensure the Indigenous Nation override still works
    if (a.category && a.category.startsWith("Art by Specific Indigenous Nation")) {
      periodCategory = "Art by Specific Indigenous Nation";
    }

    return {
      ...a,
      period: periodCategory,  // key for layers
      region: deriveRegion(a.coords),
      featured: !!a.featured,
      sensitivity: a.sensitivity || 'exact',
    };
  });

      // Once we have data, initialize UI
      initMap();
      populateLayerControls();
      renderLegend();
      loadFeaturedArt();
    })
    .catch(err => console.error('Error loading artworks:', err));
  // ✅ Search redirect wiring
  const searchInput = document.getElementById("search-input");
  const searchBtn = document.querySelector(".icon-button"); // match your markup

  function doRedirect() {
    const query = encodeURIComponent(searchInput.value.trim());
    if (query) {
      window.location.href = `/src/cycle2/pages/browse-art-list/browse-art-list.html?search=${query}`;
    } else {
      window.location.href = `/src/cycle2/pages/browse-art-list/browse-art-list.html`;
    }
  }

  if (searchBtn) {
    searchBtn.addEventListener("click", (e) => {
      e.preventDefault(); // prevent form submission reload
      doRedirect();
    });
  }

  if (searchInput) {
    searchInput.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        doRedirect();
      }
    });
  }
});

/* -------------------------
   Init map
   ------------------------- */
function initMap() {
  map = L.map('map');

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "© OpenStreetMap contributors",
    maxZoom: 10,
  }).addTo(map);

  // Australia bounding box: [southWest, northEast]
  let australiaBounds = [
    [-44.0, 112.0], // Southwest (near Tasmania / WA)
    [-10.0, 154.0]  // Northeast (Cape York / Coral Sea)
  ];

  map.fitBounds(australiaBounds);

    // ✅ Normalize categories
  artData.forEach(art => {
    if (art.category && art.category.startsWith("Art by Specific Indigenous Nation")) {
      art.category = "Art by Specific Indigenous Nation";
    }
  });

  // dynamically get all unique periods from artData
  let categories = [...new Set(artData.map(a => a.period))]; // unique periods
  categories.forEach(cat => {
    layerGroups[cat] = L.layerGroup().addTo(map);
  });

  // add markers
  addMarkersToMap();

  // adjust view based on markers (if needed)
  fitMapToVisibleLayers();
}

/* -------------------------
   Add markers / circles to layer groups
   ------------------------- */
function addMarkersToMap() {
  // 1️⃣ Clear existing layers
  Object.values(layerGroups).forEach(lg => lg.clearLayers());

  // 2️⃣ Loop over artData (fetched JSON)
  artData.forEach((art) => {
    // Skip hidden artworks
    if (art.sensitivity === "hidden") return;

    const lat = art.coords?.lat;
    const lng = art.coords?.lng;
    if (lat == null || lng == null) return;

    const cat = art.period;        // ALWAYS use period as grouping key
    const lg = layerGroups[cat];   // will correctly match "Ancient Art", "Contemporary Public Art", etc.
    // now matches "Ancient Art", "Contemporary Public Art", etc.
    // now correctly finds the right group

    if (!lg) return;

    // Popup HTML
    const popupHTML = `
      <div class="custom-popup">
        <div class="popup-title">${escapeHtml(art.title)}</div>
        <div class="popup-artist">by ${escapeHtml(art.artist)}</div>
        <div class="popup-community">${escapeHtml(art.community)}</div>
        <p>${escapeHtml(art.description).slice(0, 140)}${art.description.length > 140 ? '…' : ''}</p>
        <button 
          type="button" 
          onclick="window.location.href='/src/cycle2/pages/art-detail-page/art-detail-page.html?id=${encodeURIComponent(art.id)}'"
          class="btn btn-primary btn-small"
        >
          View Details
        </button>
      </div>
    `;

    // 3️⃣ Add marker / circle depending on sensitivity
    if (art.sensitivity === "exact") {
      const marker = L.marker([lat, lng], { icon: exactIcon }).bindPopup(popupHTML);
      lg.addLayer(marker);
    } else if (art.sensitivity === "other") {
      const marker = L.marker([lat, lng], { icon: exactIcon }).bindPopup(popupHTML);
      lg.addLayer(marker);
    } else if (art.sensitivity === "locality") {
      const circle = L.circle([lat, lng], {
        radius: 15000,
        color: LOCALITY_COLOR,
        fillColor: LOCALITY_COLOR,
        fillOpacity: 0.12,
        weight: 2,
      }).bindPopup(popupHTML + "<p><em>Approximate locality shown for cultural sensitivity</em></p>");
      lg.addLayer(circle);

      const subtle = L.circleMarker([lat, lng], { radius: 5, color: "#b45309", fillColor: "#b45309", fillOpacity: 0.9 })
        .bindPopup(popupHTML);
      lg.addLayer(subtle);

    } else if (art.sensitivity === "region") {
      const regionCircle = L.circle([lat, lng], {
        radius: 70000,
        color: REGION_COLOR,
        fillColor: REGION_COLOR,
        fillOpacity: 0.08,
        weight: 2,
      }).bindPopup(popupHTML + "<p><em>General region only (sensitive)</em></p>");
      lg.addLayer(regionCircle);
    }
  });

  // 4️⃣ Adjust map view to fit markers
  fitMapToVisibleLayers();
}


/* -------------------------
   Sidebar - layer controls (custom)
   ------------------------- */
function populateLayerControls() {
  const controlDiv = document.getElementById("map-layer-control");
  if (!controlDiv) return;

  controlDiv.innerHTML = "<h4>Categories</h4><div class='layer-list' id='layerList'></div>";
  const list = controlDiv.querySelector("#layerList");

  const categories = Object.keys(layerGroups);
  categories.forEach((cat) => {
    const label = document.createElement("label");
    label.className = "layer-item";

    // map category name → badge class
    let badgeClass = CATEGORY_COLORS[cat] || "uncategorised";


    label.innerHTML = `
      <input type="checkbox" data-category="${escapeHtml(cat)}" checked />
      <span class="layer-badge ${badgeClass}"></span>
      <span>${escapeHtml(cat)}</span>
    `;
    list.appendChild(label);
  });

  // toggle layers
  list.addEventListener("change", (e) => {
    const input = e.target;
    if (input && input.matches("input[data-category]")) {
      const cat = input.getAttribute("data-category");
      if (input.checked) map.addLayer(layerGroups[cat]);
      else map.removeLayer(layerGroups[cat]);
    }
  });
}


/* -------------------------
   Legend (uses same icons / images as map)
   ------------------------- */
function renderLegend() {
  const legendDiv = document.getElementById("map-legend");
  if (!legendDiv) return;

  const exactSrc = exactIcon.options.iconUrl;
  const localitySrc = localityCircleImg;
  const regionSrc = regionCircleImg;

  legendDiv.innerHTML = `
    <h4>Legend</h4>
    <div class="legend-item"><img class="legend-icon" src="${exactSrc}" alt="Exact marker"> Exact location</div>
    <div class="legend-item"><img class="legend-icon" src="${localitySrc}" alt="Locality icon"> General locality (approx)</div>
    <div class="legend-item"><img class="legend-icon" src="${regionSrc}" alt="Region icon"> Region only</div>
    <div style="margin-top:8px; font-size:0.88rem; color:#555;"><em>Markers adjust by sensitivity. Hidden entries are not shown.</em></div>
  `;
}

/* -------------------------
   Fit map to visible layers if anything is present
   ------------------------- */
function fitMapToVisibleLayers() {
  const allBounds = [];
  Object.values(layerGroups).forEach((lg) => {
    lg.eachLayer((lyr) => {
      try {
        if (lyr.getBounds) {
          const b = lyr.getBounds();
          if (b.isValid && b.isValid()) allBounds.push(b);
        } else if (lyr.getLatLng) {
          const p = lyr.getLatLng();
          allBounds.push(L.latLngBounds(p, p));
        }
      } catch (err) {
        // ignore
      }
    });
  });

  if (!allBounds.length) return;
  // union of bounds
  let union = allBounds[0];
  for (let i = 1; i < allBounds.length; i++) union = union.extend(allBounds[i]);
  map.fitBounds(union.pad(0.15));
}

/* -------------------------
   Featured art: show latest 3 (by date)
   ------------------------- */
function loadFeaturedArt() {
  const container = document.getElementById("featuredArt");
  if (!container) return;

  const latest = [...artData]
    .sort((a, b) => new Date(b.date) - new Date(a.date))
    .slice(0, 3);

  container.innerHTML = "";
  latest.forEach((art) => {
    const card = document.createElement("div");
    card.className = "art-card";
    card.innerHTML = `
      <img src="${art.image || 'https://placehold.co/640x360'}" alt="${escapeHtml(art.title)}">
      <div class="art-card-content">
        <h3>${escapeHtml(art.title)}</h3>
        <div class="artist">by ${escapeHtml(art.artist)}</div>
        <p><strong>Community:</strong> ${escapeHtml(art.community)}</p>
        <p>${escapeHtml(art.description).slice(0, 140)}${art.description.length > 140 ? '…' : ''}</p>
        <p><small>Added: ${formatDate(art.date)}</small></p>
        <button 
          type="button" 
          onclick="window.location.href='/src/cycle2/pages/art-detail-page/art-detail-page.html?id=${encodeURIComponent(art.id)}'"
          class="btn btn-primary btn-small"
        >
          View Details
        </button>
      </div>
    `;
    container.appendChild(card);
  });
}


/* -------------------------
   Utilities
   ------------------------- */
function escapeHtml(s) {
  return String(s || "").replace(/[&<>"']/g, (m) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[m]);
}
function formatDate(d) {
  const dt = new Date(d);
  return dt.toLocaleDateString('en-AU', { year:'numeric', month:'long', day:'numeric' });
}

const toggleBtn = document.getElementById('advanced-search-toggle');
const panel = document.getElementById('advanced-search-panel');

toggleBtn?.addEventListener('click', () => {
  const isHidden = panel.hasAttribute('hidden');
  if (isHidden) {
    panel.removeAttribute('hidden');
    toggleBtn.textContent = 'Hide Advanced Search';
  } else {
    panel.setAttribute('hidden', '');
    toggleBtn.textContent = 'Advanced Search';
  }
  panel.classList.toggle('show');
  toggleBtn.textContent = panel.classList.contains('show') ? 'Hide Advanced Search' : 'Advanced Search';

});

// Optional: handle "Apply Filters" click
document.getElementById('apply-advanced-search')?.addEventListener('click', () => {
  const keyword = document.getElementById('keyword-search').value;
  const category = document.getElementById('category-filter').value;
  const period = document.getElementById('period-filter').value;
  const location = document.getElementById('location-filter').value;

  console.log({ keyword, category, period, location });
  // Add your filter logic here, e.g., redirect or AJAX search
});

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 2
Provided dynamic interaction samples
#-# END COMMENT BLOCK #-# */