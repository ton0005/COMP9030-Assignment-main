// submit-artwork.js
import { addArtwork } from "../../shared/js/artworks.js";

document.addEventListener("DOMContentLoaded", () => {
  console.log("submit-artwork.js loaded");

  const menuToggle = document.getElementById("menu-toggle");
  const artistRadios = document.querySelectorAll('input[name="artist-option"]');
  const artistNameInput = document.getElementById("artist-name");
  const addImageBtn = document.getElementById("add-image");
  const imageContainer = document.getElementById("image-upload-container");
  const dropzone = imageContainer?.querySelector(".image-dropzone");
  const fileInput = imageContainer?.querySelector(".image-input");
  const previewContainer = imageContainer?.querySelector(".image-preview");
  const form = document.getElementById("submit-artwork-form");
  const saveDraftBtn = document.getElementById("save-draft");
  const cancelBtn = document.getElementById("cancel");

  // Sidebar toggle
  menuToggle?.addEventListener("click", () => {
    document.body.classList.toggle("sidebar-expanded");
  });

  // Artist name logic
  artistRadios.forEach(radio => {
    radio.addEventListener("change", () => {
      if (radio.value === "self" && radio.checked) {
        artistNameInput.value = "John Doe";
        artistNameInput.disabled = true;
        artistNameInput.placeholder = "";
      } else if (radio.value === "credit" && radio.checked) {
        artistNameInput.value = "";
        artistNameInput.disabled = false;
        artistNameInput.placeholder = "Enter artist/community name";
      }
    });
  });

  // Handle files for preview
  function handleFiles(files) {
    [...files].forEach(file => {
      if (!file.type.startsWith("image/")) return;
      const reader = new FileReader();
      reader.onload = e => {
        const div = document.createElement("div");
        div.className = "preview-item";
        div.innerHTML = `
          <img src="${e.target.result}" alt="${escapeHtml(file.name)}">
          <button type="button" class="remove-image">&times;</button>
        `;
        previewContainer.appendChild(div);
      };
      reader.readAsDataURL(file);
    });
  }

  // Drag & drop events
  ["dragover", "dragenter"].forEach(evt =>
    dropzone?.addEventListener(evt, e => { e.preventDefault(); dropzone.classList.add("dragover"); })
  );
  ["dragleave", "drop"].forEach(evt =>
    dropzone?.addEventListener(evt, e => { e.preventDefault(); dropzone.classList.remove("dragover"); })
  );
  dropzone?.addEventListener("drop", e => handleFiles(e.dataTransfer.files));
  dropzone?.addEventListener("click", () => fileInput.click());
  addImageBtn?.addEventListener("click", () => fileInput.click());
  fileInput?.addEventListener("change", e => { handleFiles(e.target.files); fileInput.value = ""; });

  // Remove preview images
  previewContainer?.addEventListener("click", e => {
    if (e.target.classList.contains("remove-image")) {
      e.stopPropagation();
      e.target.parentElement.remove();
    }
  });

  // Escape HTML helper
  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, m => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[m]));
  }

  // Collect form data
function getFormData(submissionStatus) {
  // Helper to safely get value of input or return empty string
  const getValue = (id) => document.getElementById(id)?.value || "";

  const title = getValue("art-title");
  const description = getValue("art-description");
  const type = getValue("art-type");
  const period = getValue("period-category");
  
  const artistOption = document.querySelector('input[name="artist-option"]:checked')?.value || "self";
  const artistName = getValue("artist-name");
  const artist = artistOption === "self" ? "John Doe" : artistName;

  const location = getValue("select-location");

  // Draft entries can have empty date & status
  const date = submissionStatus === "Submitted" ? new Date().toISOString().split("T")[0] : "";
  const status = submissionStatus === "Submitted" ? "Pending" : "";

  // Collect images from preview, fallback to empty array
  const images = Array.from(previewContainer?.querySelectorAll("img") || []).map(img => img.src);

  const lat = getValue("map-lat");
  const lng = getValue("map-lng");

  return { title, description, type, period, artist, location, date, status, submission: submissionStatus, images, lat, lng };
}


  function saveArtwork(submissionStatus) {
    addArtwork(artwork);
    alert(submissionStatus === "Draft" ? "Draft saved!" : "Artwork submitted successfully!");
    window.location.href = "/src/cycle2/pages/manage-submissions/manage-submissions.html";

  }

    // Save draft
  saveDraftBtn?.addEventListener("click", () => {
    alert("Draft saved!");
    window.history.back();
  });
  // Save & Submit
  form?.addEventListener("submit", e => { e.preventDefault(); saveArtwork("Submitted"); });

  // Cancel
  cancelBtn?.addEventListener("click", () => {
    if (confirm("Discard unsaved changes?")) window.history.back();
  });

  // Initialize Leaflet map
  const map = L.map("art-map").setView([0, 0], 2);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(map);

  let marker;
  map.on("click", e => {
    const { lat, lng } = e.latlng;
    if (!marker) {
      marker = L.marker([lat, lng], { draggable: true }).addTo(map);
      marker.on("dragend", updateLatLngInputs);
    } else {
      marker.setLatLng([lat, lng]);
    }
    updateLatLngInputs();
  });

  function updateLatLngInputs() {
    if (marker) {
      const { lat, lng } = marker.getLatLng();
      document.getElementById("map-lat").value = lat;
      document.getElementById("map-lng").value = lng;
    }
  }
});

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 2
Gave simplification of technical work
#-# END COMMENT BLOCK #-# */