// Dummy artwork data with submission type
import { artworks } from "../../shared/js/artworks.js";

// Render table
export function renderArtworkTable(data) {
  const tbody = document.querySelector("#artworks-table tbody");
  tbody.innerHTML = "";

  data.forEach(art => {
    const isDraft = art.submission === "Draft";
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td><input type="checkbox" class="row-checkbox"/></td>
      <td class="name-with-avatar">
        <img src="${art.image}" class="table-artwork" alt="${art.title}"/> ${art.title}
      </td>
      <td>${art.submission}</td>
      <td>${art.type}</td>
      <td>${isDraft ? "" : art.date}</td>
      <td>${isDraft ? "" : `<span class="status ${art.status.toLowerCase()}">${art.status}</span>`}</td>
      <td class="artwork-actions">
        <button class="btn-small btn-edit">Edit</button>
        <button class="btn-small btn-delete">Delete</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}



// Initialize dropdowns
export function initDropdowns(onChangeCallback) {
  const dropdowns = document.querySelectorAll(".filter-dropdown");
  dropdowns.forEach(dd => {
    const selected = dd.querySelector(".filter-selected span");
    const options = dd.querySelector(".filter-options");

    dd.addEventListener("click", e => {
      e.stopPropagation();
      const open = options.style.display === "block";
      document.querySelectorAll(".filter-options").forEach(o => o.style.display = "none");
      options.style.display = open ? "none" : "block";
    });

    options.querySelectorAll("li").forEach(li => {
      li.addEventListener("click", e => {
        selected.textContent = li.dataset.value;
        options.style.display = "none";
        onChangeCallback(); // auto-update
      });
    });
  });

  document.addEventListener("click", () => {
    document.querySelectorAll(".filter-options").forEach(o => o.style.display = "none");
  });
}

// Apply filters
export function applyFilters() {
  const artType = document.querySelector('[data-dropdown="art-type"] .filter-selected span').textContent;
  const status = document.querySelector('[data-dropdown="status"] .filter-selected span').textContent;
  const submission = document.querySelector('[data-dropdown="submission"] .filter-selected span').textContent;
  const search = document.querySelector("#search-input").value.toLowerCase();

  const filtered = artworks.filter(art => {
    const matchType = artType === "All" || art.type === artType;
    const matchStatus = status === "All" || art.status === status;
    const matchSubmission = submission === "All" || art.submission === submission;
    const matchSearch = art.title.toLowerCase().includes(search) || art.artist.toLowerCase().includes(search);
    return matchType && matchStatus && matchSubmission && matchSearch;
  });

  renderArtworkTable(filtered);
}

// Call this after rendering the table
function initSelectAll() {
  const selectAll = document.getElementById("select-all-checkbox");
  const tbody = document.querySelector("#artworks-table tbody");

  if (!selectAll || !tbody) return;

  // When header checkbox is clicked
  selectAll.addEventListener("change", () => {
    const checked = selectAll.checked;
    tbody.querySelectorAll(".row-checkbox").forEach(cb => cb.checked = checked);
  });

  // Update header checkbox if any row checkbox is manually changed
  tbody.addEventListener("change", e => {
    if (e.target.classList.contains("row-checkbox")) {
      const all = Array.from(tbody.querySelectorAll(".row-checkbox"));
      selectAll.checked = all.every(cb => cb.checked);
    }
  });
}


// Initialize page
document.addEventListener("DOMContentLoaded", () => {
//   const artworks = getArtworks(); // Load from localStorage
  renderArtworkTable(artworks);
  initDropdowns(applyFilters);
  document.querySelector("#search-input").addEventListener("input", applyFilters);

  initSelectAll(); // ✅ initialize select all behavior
});

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 2
Provided translation of ideas into code
#-# END COMMENT BLOCK #-# */