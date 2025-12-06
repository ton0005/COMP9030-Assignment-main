// Fetch artworks from backend (manage-submissions.inc.php)
async function fetchSubmissions() {
  try {
    const response = await fetch("./manage-submissions.inc.php");
    if (!response.ok) throw new Error("Network response was not ok");
    const data = await response.json();
    return data;
  } catch (err) {
    console.error("Fetch error:", err);
    return [];
  }
}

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
        <button class="btn-small btn-edit" data-id="${art.id}">Edit</button>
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

// Storing all fetched data globally
let allSubmissions = [];

// Apply filters
export function applyFilters() {
  const artType = document.querySelector('[data-dropdown="art-type"] .filter-selected span').textContent;
  const status = document.querySelector('[data-dropdown="status"] .filter-selected span').textContent;
  const submission = document.querySelector('[data-dropdown="submission"] .filter-selected span').textContent;
  const search = document.querySelector("#search-input").value.toLowerCase();

  const filtered = allSubmissions.filter(art => {
    const matchType = artType === "All" || art.type === artType;
    const matchStatus = status === "All" || art.status === status;
    const matchSubmission = submission === "All" || art.submission === submission;
    const matchSearch =
      art.title.toLowerCase().includes(search) ||
      (art.artist && art.artist.toLowerCase().includes(search));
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
document.addEventListener("DOMContentLoaded", async () => {
  allSubmissions = await fetchSubmissions();
  renderArtworkTable(allSubmissions);

  initDropdowns(applyFilters);
  document.querySelector("#search-input").addEventListener("input", applyFilters);
  initSelectAll();

  // Add dynamic Edit and Delete button behavior
  document.addEventListener("click", function(e) {
  // Edit button
  if (e.target.classList.contains("btn-edit")) {
    const id = e.target.dataset.id;
    if (id) {
      window.location.href = `../submit-artwork/submit-artwork.php?id=${id}`;
    }
  }

  // Delete button
  if (e.target.classList.contains("btn-delete")) {
    (async () => {
      const row = e.target.closest("tr");
      const id = row?.querySelector(".btn-edit")?.dataset.id;

      if (!id) {
        alert("Error: No submission ID found.");
        return;
      }

      const confirmDelete = confirm("Are you sure you want to delete this submission?");
      if (!confirmDelete) return;

      try {
        const response = await fetch(`../submit-artwork/submit-artwork.inc.php`, {
          method: "DELETE",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `id=${id}`
        });

        const result = await response.json();

        if (result.success) {
          alert("Submission deleted successfully.");
          // Remove from local array and re-render
          allSubmissions = allSubmissions.filter(a => a.id != id);
          renderArtworkTable(allSubmissions);
        } else {
          throw new Error(result.error || "Unknown error deleting submission");
        }
      } catch (err) {
        console.error("Delete error:", err);
        alert("Failed to delete submission. Please try again.");
      }
    })();
  }
});

});

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Provided translation of ideas into code and improved initial behaviours.
#-# END COMMENT BLOCK #-# */