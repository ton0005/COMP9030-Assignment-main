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
  // ✅ Use artworks directly from PHP
  if (typeof ARTWORKS_DATA !== "undefined" && Array.isArray(ARTWORKS_DATA)) {
    artData = (ARTWORKS_DATA || []).map(a => {
      return {
        ...a,
        type: a.type || 'Other',              // ensure we have a valid type
        region: deriveRegion(a.coords),       // still call deriveRegion
        featured: !!a.featured,
        sensitivity: a.sensitivity || 'exact' // for now, only "exact" will show
      };
    });

    // ✅ Once we have data, initialize everything
    initMap();
    populateLayerControls();
    renderLegend();
    loadFeaturedArt();
  } else {
    console.error("No ARTWORKS_DATA found or invalid format.");
  }
  const searchInput = document.getElementById("search-input");
  const searchBtn = document.querySelector(".icon-button"); // match your markup

  function doRedirect() {
    const query = encodeURIComponent(searchInput.value.trim());
    if (query) {
      window.location.href = `pages/browse-art-list/browse-art-list.php?search=${query}`;
    } else {
      window.location.href = `pages/browse-art-list/browse-art-list.php`;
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

  const browseBtn = document.getElementById("browse-arts-btn");

  browseBtn?.addEventListener("click", (e) => {
    e.preventDefault(); // prevent default link
    doRedirect();       // use the same search logic
  });

});

/* -------------------------
   Init map (uses ARTWORK_TYPES)
   ------------------------- */
function initMap() {
  console.log("✅ Initializing map...");

  map = L.map('map');
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "© OpenStreetMap contributors",
    maxZoom: 10,
  }).addTo(map);

  // Fit to Australia
  const australiaBounds = [
    [-44.0, 112.0],
    [-10.0, 154.0],
  ];
  map.fitBounds(australiaBounds);

  // ✅ Create one layer group per artwork type
  console.log("🎨 ARTWORK_TYPES =", ARTWORK_TYPES);
  ARTWORK_TYPES.forEach(type => {
    layerGroups[type] = L.layerGroup().addTo(map);
  });

  // Add markers to map
  addMarkersToMap();
}

// /* -------------------------
//    Add markers (no sensitivity check)
//    ------------------------- */
// function addMarkersToMap() {
//   console.log("🖼 Adding markers...");

//   // Clear old layers
//   Object.values(layerGroups).forEach(lg => lg.clearLayers());
//   let added = 0;

//   artData.forEach(art => {
//     // 🗺 Ensure we have valid coordinates
//     const lat = art.coords?.lat ?? parseFloat(art.lat);
//     const lng = art.coords?.lng ?? parseFloat(art.lng);
//     if (!lat || !lng || isNaN(lat) || isNaN(lng)) {
//       console.warn("⚠️ Artwork missing valid coords:", art);
//       return;
//     }

//     const type = art.type || "Other";
//     const group = layerGroups[type];
//     if (!group) {
//       console.warn(`⚠️ No layer group found for type: ${type}`);
//       return;
//     }

//     // 🪧 Popup HTML
//     const popupHTML = `
//       <div class="custom-popup">
//         <div class="popup-title">${escapeHtml(art.title)}</div>
//         <div class="popup-artist">by ${escapeHtml(art.artist || '')}</div>
//         <p>${escapeHtml(art.description || '').slice(0, 120)}${art.description?.length > 120 ? '…' : ''}</p>
//         <button 
//           type="button" 
//           onclick="window.location.href='pages/art-detail-page/art-detail-page.php?id=${encodeURIComponent(art.id)}'"
//           class="btn btn-primary btn-small">
//           View Details
//         </button>
//       </div>
//     `;

//     // 📍 Create the marker
//     const marker = L.marker([lat, lng], { icon: exactIcon }).bindPopup(popupHTML);
//     group.addLayer(marker);
//     added++;
//   });

//   console.log(`✅ Added ${added} markers`);
//   fitMapToVisibleLayers();
// }

function addMarkersToMap() {
  console.log("🖼 Adding markers with sensitivity...");

  Object.values(layerGroups).forEach(lg => lg.clearLayers());
  let added = 0;

  artData.forEach((art) => {
    const lat = art.coords?.lat;
    const lng = art.coords?.lng;
    if (!lat || !lng) return;

    // const popupHTML = `
    //   <div class="custom-popup">
    //     <div class="popup-title">${escapeHtml(art.title)}</div>
    //     <div class="popup-artist">by ${escapeHtml(art.artist || '')}</div>
    //     <p>${escapeHtml(art.description || '').slice(0, 120)}${art.description?.length > 120 ? '…' : ''}</p>
    //     <button 
    //       type="button" 
    //       onclick="window.location.href='pages/art-detail-page/art-detail-page.php?id=${encodeURIComponent(art.id)}'"
    //       class="btn btn-primary btn-small">View Details</button>
    //   </div>
    // `;

    const popupHTML = `
      <div class="custom-popup">
        ${art.image ? `<img src="${art.image}" alt="${escapeHtml(art.title)}" style="width:100%;border-radius:8px;margin-bottom:6px;">` : ''}
        <div class="popup-title">${escapeHtml(art.title)}</div>
        <div class="popup-artist">by ${escapeHtml(art.artist || '')}</div>
        <p>${escapeHtml(art.description || '').slice(0, 120)}${art.description?.length > 120 ? '…' : ''}</p>
        <button 
          type="button" 
          onclick="window.location.href='pages/art-detail-page/art-detail-page.php?id=${encodeURIComponent(art.id)}'"
          class="btn btn-primary btn-small">View Details</button>
      </div>
    `;


    const sensitivity = art.sensitivity;
    let layer = null;

    switch (sensitivity) {
      case 'level-1': // exact
        layer = L.marker([lat, lng], { icon: exactIcon });
        break;
      case 'level-2': // general locality
        layer = L.circle([lat, lng], {
          radius: 10000,
          color: LOCALITY_COLOR,
          fillColor: LOCALITY_COLOR,
          fillOpacity: 0.2
        });
        break;
      case 'level-3': // region only
        layer = L.circle([lat, lng], {
          radius: 70000,
          color: REGION_COLOR,
          fillColor: REGION_COLOR,
          fillOpacity: 0.1
        });
        break;
      case 'level-4': // hidden
        return; // skip showing it entirely
    }

    if (layer) {
      layer.bindPopup(popupHTML);
      const type = art.type || "Other";
      const group = layerGroups[type] || layerGroups["Other"];
      group.addLayer(layer);
      added++;
    }
  });

  console.log(`✅ Added ${added} artworks`);
  fitMapToVisibleLayers();
}


/* -------------------------
   Populate layer controls
   ------------------------- */
function populateLayerControls() {
  const controlDiv = document.getElementById("map-layer-control");
  if (!controlDiv) return;

  controlDiv.innerHTML = "<h4>Artwork Types</h4><div class='layer-list' id='layerList'></div>";
  const list = controlDiv.querySelector("#layerList");

  Object.keys(layerGroups).forEach((cat) => {
    const label = document.createElement("label");
    label.className = "layer-item";

    const badgeClass = CATEGORY_COLORS[cat] || "uncategorised";

    label.innerHTML = `
      <input type="checkbox" data-category="${escapeHtml(cat)}" checked />
      <span class="layer-badge ${badgeClass}"></span>
      <span>${escapeHtml(cat)}</span>
    `;
    list.appendChild(label);
  });

  list.addEventListener("change", (e) => {
    const input = e.target;
    if (input && input.matches("input[data-category]")) {
      const cat = input.getAttribute("data-category");
      if (input.checked) map.addLayer(layerGroups[cat]);
      else map.removeLayer(layerGroups[cat]);
    }
  });
}

// /* -------------------------
//    Add markers / circles to layer groups
//    ------------------------- */
// function addMarkersToMap() {
//   // 1️⃣ Clear existing layers
//   Object.values(layerGroups).forEach(lg => lg.clearLayers());

//   // 2️⃣ Loop over artData (fetched JSON)
//   artData.forEach((art) => {
//     // Skip hidden artworks
//     if (art.sensitivity === "hidden") return;

//     const lat = art.coords?.lat;
//     const lng = art.coords?.lng;
//     if (lat == null || lng == null) return;

//     const cat = art.period;        // ALWAYS use period as grouping key
//     const lg = layerGroups[cat];   // will correctly match "Ancient Art", "Contemporary Public Art", etc.
//     // now matches "Ancient Art", "Contemporary Public Art", etc.
//     // now correctly finds the right group

//     if (!lg) return;

//     // Popup HTML
//     const popupHTML = `
//       <div class="custom-popup">
//         <div class="popup-title">${escapeHtml(art.title)}</div>
//         <div class="popup-artist">by ${escapeHtml(art.artist)}</div>
//         <div class="popup-community">${escapeHtml(art.community)}</div>
//         <p>${escapeHtml(art.description).slice(0, 140)}${art.description.length > 140 ? '…' : ''}</p>
//         <button 
//           type="button" 
//           onclick="window.location.href='pages/art-detail-page/art-detail-page.php?id=${encodeURIComponent(art.id)}'"
//           class="btn btn-primary btn-small"
//         >
//           View Details
//         </button>
//       </div>
//     `;

//     // 3️⃣ Add marker / circle depending on sensitivity
//     if (art.sensitivity === "exact") {
//       const marker = L.marker([lat, lng], { icon: exactIcon }).bindPopup(popupHTML);
//       lg.addLayer(marker);
//     } else if (art.sensitivity === "other") {
//       const marker = L.marker([lat, lng], { icon: exactIcon }).bindPopup(popupHTML);
//       lg.addLayer(marker);
//     } else if (art.sensitivity === "locality") {
//       const circle = L.circle([lat, lng], {
//         radius: 15000,
//         color: LOCALITY_COLOR,
//         fillColor: LOCALITY_COLOR,
//         fillOpacity: 0.12,
//         weight: 2,
//       }).bindPopup(popupHTML + "<p><em>Approximate locality shown for cultural sensitivity</em></p>");
//       lg.addLayer(circle);

//       const subtle = L.circleMarker([lat, lng], { radius: 5, color: "#b45309", fillColor: "#b45309", fillOpacity: 0.9 })
//         .bindPopup(popupHTML);
//       lg.addLayer(subtle);

//     } else if (art.sensitivity === "region") {
//       const regionCircle = L.circle([lat, lng], {
//         radius: 70000,
//         color: REGION_COLOR,
//         fillColor: REGION_COLOR,
//         fillOpacity: 0.08,
//         weight: 2,
//       }).bindPopup(popupHTML + "<p><em>General region only (sensitive)</em></p>");
//       lg.addLayer(regionCircle);
//     }
//   });

//   // 4️⃣ Adjust map view to fit markers
//   fitMapToVisibleLayers();
// }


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
  if (!container) {
    console.error('Featured art container not found!');
    return;
  }

  const latest = [...artData]
    .sort((a, b) => new Date(b.date) - new Date(a.date))
    .slice(0, 3);

  console.log('Loading featured art:', latest.length, 'items');
  console.log('Featured art data:', latest);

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
          onclick="window.location.href='pages/art-detail-page/art-detail-page.php?id=${encodeURIComponent(art.id)}'"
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


/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 2
Provided translation of ideas into code and improved initial behaviours.
#-# END COMMENT BLOCK #-# */