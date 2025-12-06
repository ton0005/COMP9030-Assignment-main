// submit-artwork.js
import { addArtwork } from "../../shared/js/artworks.js";

document.addEventListener("DOMContentLoaded", () => {
  console.log("submit-artwork.js loaded");

  // === DOM Elements ===
  // const artistRadios = document.querySelectorAll('input[name="artist-option"]');
  // const artistNameInput = document.getElementById("artist-name");
  const addImageBtn = document.getElementById("add-image");
  const imageContainer = document.getElementById("image-upload-container");
  const dropzone = imageContainer?.querySelector(".image-dropzone");
  const fileInput = imageContainer?.querySelector(".image-input");
  const previewContainer = imageContainer?.querySelector(".image-preview");
  const form = document.getElementById("submit-artwork-form");
  const saveDraftBtn = document.getElementById("saveDraftBtn");
  const cancelBtn = document.getElementById("cancel");
  const submissionId = document.getElementById("submission-id")?.value;
  
function applyArtistRoleLogic(user) {
  const artistNameInput = document.getElementById("artist-name");
  const iAmArtistRadio = document.getElementById("i-am-artist");
  const creditArtistRadio = document.getElementById("credit-artist");

  const role = user.role?.toLowerCase() || "";
  const name = user.full_name?.trim() || "";

  // Reset
  iAmArtistRadio.checked = false;
  creditArtistRadio.checked = false;
  iAmArtistRadio.disabled = false;
  creditArtistRadio.disabled = false;
  artistNameInput.disabled = false;

  if (role === "artist") {
    // ✅ Default to "I am the artist"
    iAmArtistRadio.checked = true;
    artistNameInput.value = name;
    artistNameInput.disabled = true;

    // Allow switching to "Credit artist"
    iAmArtistRadio.addEventListener("change", () => {
      if (iAmArtistRadio.checked) {
        artistNameInput.value = name;
        artistNameInput.disabled = true;
      }
    });

    creditArtistRadio.addEventListener("change", () => {
      if (creditArtistRadio.checked) {
        artistNameInput.disabled = false;
        artistNameInput.value = "";
      }
    });

    console.log("✅ Artist logged in → 'I am the artist' selected (editable credit allowed)");

  } else if (role === "user") {
    // 🚫 User cannot select "I am the artist"
    iAmArtistRadio.disabled = true;
    creditArtistRadio.checked = true;
    artistNameInput.disabled = false;
    artistNameInput.value = "";

    console.log("✅ Regular user → 'Credit artist' only, 'I am the artist' disabled");

  } else {
    // Fallback: treat as user
    iAmArtistRadio.disabled = true;
    creditArtistRadio.checked = true;
    artistNameInput.disabled = false;
    artistNameInput.value = "";
    console.log("⚠️ Unknown role → treated as 'user'");
  }
}


// Keep checking until window.loggedInUser exists
function waitForLoggedInUser(maxAttempts = 20) {
  if (window.loggedInUser && window.loggedInUser.role) {
    applyArtistRoleLogic(window.loggedInUser);
  } else if (maxAttempts > 0) {
    setTimeout(() => waitForLoggedInUser(maxAttempts - 1), 200);
  } else {
    console.warn("⚠️ loggedInUser not found after waiting.");
  }
}

// Start the check
waitForLoggedInUser();


  // === Helper ===
  const getInput = (id) => document.getElementById(id);

  /* ==========================================================
     LOAD EXISTING SUBMISSION DATA FOR EDITING
  ========================================================== */
  (async () => {
    const id = parseInt(submissionId);
    if (id && id > 0) {
      try {
        const res = await fetch(`./submit-artwork.inc.php?id=${id}`);
        const data = await res.json();

        if (!data || !data.title) return;

        console.log("Editing existing submission:", data);

        // --- Fill artwork fields ---
        getInput("art-title").value = data.title || "";
        getInput("description").value = data.description || "";

        const artTypeSelect = getInput("art-type");
        const artType = (data.art_type || data.type || "").trim();
        if ([...artTypeSelect.options].some((opt) => opt.value === artType)) {
          artTypeSelect.value = artType;
        } else artTypeSelect.value = "";

        // No explicit art_period in DB, but still keep field optional
        getInput("period").value = data.art_period || "";

        getInput("condition").value = data.condition_notes || "";

        // ✅ Get current user name from PHP response
      let currentUserName = data.current_user_name || "";

      // --- Artist info ---
      const artistFromDB = (data.artist_name || "").trim();
      if (artistFromDB && currentUserName && artistFromDB.toLowerCase() === currentUserName.toLowerCase()) {
        document.querySelector("#i-am-artist").checked = true;
        artistNameInput.disabled = true;
        artistNameInput.value = currentUserName;
      } else {
        document.querySelector("#credit-artist").checked = true;
        artistNameInput.disabled = false;
        artistNameInput.value = artistFromDB;
      }

      // Call setupArtistRadioLogic AFTER setting initial state
      setupArtistRadioLogic(currentUserName);

        function setupArtistRadioLogic(currentUserName) {
          const normalizedCurrentUser = currentUserName.trim().toLowerCase();

          artistRadios.forEach((radio) => {
            // Pre-check "self" if artistNameInput matches current user (case-insensitive)
            if (
              radio.value === "self" &&
              artistNameInput.value.trim().toLowerCase() === normalizedCurrentUser
            ) {
              radio.checked = true;
              artistNameInput.disabled = true;
              artistNameInput.value = currentUserName; // ensure proper formatting
            }

            radio.addEventListener("change", () => {
              if (radio.value === "self" && radio.checked) {
                artistNameInput.value = currentUserName;
                artistNameInput.disabled = true;
              } else if (radio.value === "credit" && radio.checked) {
                artistNameInput.value = "";
                artistNameInput.disabled = false;
              }
            });
          });
        }



        // --- Location info ---
        if (data.location) {
          const locationSelect = getInput("location");
          const normalized = data.location.toLowerCase();
          const stateMap = {
            "new south wales": "nsw",
            "nsw": "nsw",
            "victoria": "vic",
            "vic": "vic",
            "queensland": "qld",
            "qld": "qld",
            "south australia": "sa",
            "sa": "sa",
            "western australia": "wa",
            "wa": "wa",
            "tasmania": "tas",
            "tas": "tas",
            "northern territory": "nt",
            "nt": "nt",
            "australian capital territory": "act",
            "act": "act",
          };
          const mapped = stateMap[normalized] || normalized;

          let matched = false;
          for (const opt of locationSelect.options) {
            if (opt.value.toLowerCase() === mapped) {
              locationSelect.value = opt.value;
              matched = true;
              break;
            }
          }

          if (!matched) {
            const newOpt = document.createElement("option");
            newOpt.value = mapped;
            newOpt.textContent = data.location;
            locationSelect.appendChild(newOpt);
            locationSelect.value = mapped;
          }
        }

        getInput("location-notes").value = data.location_notes || "";

        getInput("map-lat").value = data.latitude || "";
        getInput("map-lng").value = data.longitude || "";

        if (data.latitude && data.longitude && window.setMarkerFromData) {
          window.setMarkerFromData(data.latitude, data.longitude);
        }

        // Sensitivity
        const sensitivitySelect = getInput("sensitivity-level");
        if (sensitivitySelect && data.sensitivity_level) {
            sensitivitySelect.value = data.sensitivity_level;
        }

        // --- Image preview (from artwork_images table) ---
        if (previewContainer) {
          previewContainer.innerHTML = "";

          const images = Array.isArray(data.images)
            ? data.images
            : data.image_path
            ? [data.image_path]
            : [];

          if (images.length === 0) {
            const placeholder = document.createElement("p");
            placeholder.textContent = "No images uploaded yet.";
            previewContainer.appendChild(placeholder);
          } else {
            images.forEach((imgSrc) => {
              // Normalize image path to ensure it points to correct folder
              let src = imgSrc.trim();
              if (!src.startsWith("/cycle3/")) {
                const filename = src.split("/").pop();
                src = `/cycle3/pages/browse-art-list/img/${filename}`;
              }

              const imgDiv = document.createElement("div");
              imgDiv.className = "preview-item";
              imgDiv.innerHTML = `
                <img src="${src}" data-url="${src}" alt="${escapeHtml(data.title || 'Artwork image')}">
                <button type="button" class="remove-image">&times;</button>
              `;
              previewContainer.appendChild(imgDiv);
            });
          }
        }

        
      } catch (err) {
        console.error("Error loading artwork data:", err);
      }
    }
  })();

  /* ==========================================================
    ARTIST RADIO LOGIC
  ========================================================== */
  function setupArtistRadioLogic(currentUserName) {
    artistRadios.forEach((radio) => {
      // Pre-check "self" if artistNameInput matches current user
      if (radio.value === "self" && artistNameInput.value === currentUserName) {
        radio.checked = true;
        artistNameInput.disabled = true;
      }

      radio.addEventListener("change", () => {
        if (radio.value === "self" && radio.checked) {
          artistNameInput.value = currentUserName;
          artistNameInput.disabled = true;
        } else if (radio.value === "credit" && radio.checked) {
          artistNameInput.value = "";
          artistNameInput.disabled = false;
        }
      });
    });
  }

  function handleFiles(files) {
  [...files].forEach(async (file) => {
    if (!file.type.startsWith("image/")) return;

    const reader = new FileReader();
    reader.onload = async (e) => {
      const div = document.createElement("div");
      div.className = "preview-item";

      // Create preview with temporary src
      div.innerHTML = `
        <img src="${e.target.result}" alt="${escapeHtml(file.name)}">
        <button type="button" class="remove-image">&times;</button>
      `;
      previewContainer.appendChild(div);

      // Upload image to server
      const formData = new FormData();
      formData.append("image", file);

      try {
        const res = await fetch("../../inc/upload-image.inc.php", {
          method: "POST",
          body: formData
        });

        const text = await res.text();
        console.log("Upload response:", text);

        let result;
        try {
          result = JSON.parse(text);
        } catch (err) {
          console.error("Invalid JSON from upload:", err);
          return;
        }

        if (result.success && result.url) {
          div.querySelector("img").dataset.url = result.url;
        } else {
          console.error("Image upload failed", result.error || "Unknown error");
        }

      } catch (err) {
        console.error("Error uploading image", err);
      }
    };
    reader.readAsDataURL(file);
  });
}


  ["dragover", "dragenter"].forEach((evt) =>
    dropzone?.addEventListener(evt, (e) => {
      e.preventDefault();
      dropzone.classList.add("dragover");
    })
  );
  ["dragleave", "drop"].forEach((evt) =>
    dropzone?.addEventListener(evt, (e) => {
      e.preventDefault();
      dropzone.classList.remove("dragover");
    })
  );

  dropzone?.addEventListener("drop", (e) => handleFiles(e.dataTransfer.files));
  dropzone?.addEventListener("click", () => fileInput.click());
  addImageBtn?.addEventListener("click", () => fileInput.click());
  fileInput?.addEventListener("change", (e) => {
    handleFiles(e.target.files);
    fileInput.value = "";
  });

  previewContainer?.addEventListener("click", (e) => {
    if (e.target.classList.contains("remove-image")) {
      e.target.parentElement.remove();
    }
  });

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, (m) =>
      ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[m])
    );
  }

  /* ==========================================================
     COLLECT FORM DATA
  ========================================================== */
  function getFormData(submissionStatus) {
    const getValue = (id) => document.getElementById(id)?.value || "";

    // Get current user name from localStorage
    let currentUserName = "";
    try {
      const user = JSON.parse(localStorage.getItem("user"));
      if (user && user.full_name) {
        currentUserName = user.full_name.trim();
      }
    } catch (err) {
      console.warn("No user info found in localStorage:", err);
    }

    const title = getValue("art-title");
    const description = getValue("description");
    const art_type = getValue("art-type");
    const art_period = getValue("period");
    const condition_notes = getValue("condition");
    const artistOption = document.querySelector('input[name="artist-option"]:checked')?.value || "self";
    const artist_name = artistOption === "self" ? currentUserName : getValue("artist-name");
    const location = getValue("location");
    const location_notes = getValue("location-notes");
    const latitude = getValue("map-lat");
    const longitude = getValue("map-lng");
    const sensitivity_level = getValue("sensitivity-level");
    // const images = Array.from(previewContainer?.querySelectorAll("img") || []).map((img) => img.src);
    const images = Array.from(previewContainer?.querySelectorAll("img") || [])
      .map(img => img.dataset.url || img.src);


    return {
      submission_id: submissionId || null,
      title,
      description,
      art_type,
      art_period,
      condition_notes,
      artist_name,
      location,
      location_notes,
      latitude,
      longitude,
      sensitivity_level,
      submission: submissionStatus,
      images,
    };
  }

  /* ==========================================================
     SAVE ARTWORK
  ========================================================== */
  async function saveArtwork(submissionStatus) {
      // Handle file uploads here before collecting other form data
      const formData = new FormData(form);
      const imageFiles = formData.getAll("images");
      const images = [];

      for (const file of imageFiles) {
        if (file.size > 0) {
          const url = await uploadImage(file); // ensure this function exists
          images.push(url);
        }
      }

    const artwork = getFormData(submissionStatus);

    try {
      const res = await fetch("./submit-artwork.inc.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(artwork),
      });

      const result = await res.json();

      if (result.success) {
        // Capture submission_id returned by PHP and store it
        if (result.submission_id) {
          document.getElementById("submission-id").value = result.submission_id;
        }

        // alert(submissionStatus === "Draft" ? "Draft saved!" : "Artwork submitted!");
        if (submissionStatus === "Draft") {
            showFlashMessage("info", "Draft saved!");
        } else {
            showFlashMessage("success", "Artwork submitted!");
        }

        // Only redirect if final submission
        if (submissionStatus === "Submitted") {
          // Delay redirect by 1 second
          setTimeout(() => {
            if (result.is_admin) {
              window.location.href = "../admin-submissions-review/admin-submissions-review.php";
            } else {
              window.location.href = "../manage-submissions/manage-submissions.php";
            }
          }, 1000);
        }
      } else {
        showFlashMessage("error", result.error || "Failed to save artwork.");
        // alert("Error: " + (result.error || "Failed to save artwork."));
      }
    } catch (err) {
      console.error("Error saving artwork:", err);
      // alert("An unexpected error occurred while saving.");
      showFlashMessage("error", "An error occurred while submitting artwork.");
    }
  }


  saveDraftBtn?.addEventListener("click", () => saveArtwork("Draft"));
  form?.addEventListener("submit", (e) => {
    e.preventDefault();
    saveArtwork("Submitted");
  });
  cancelBtn?.addEventListener("click", () => {
    if (confirm("Discard unsaved changes?")) window.history.back();
  });

  /* ==========================================================
     LEAFLET MAP
  ========================================================== */
  const map = L.map("art-map").setView([-25.2744, 133.7751], 4);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(map);

  let marker = null;
  function updateLatLngInputs() {
    if (marker) {
      const { lat, lng } = marker.getLatLng();
      getInput("map-lat").value = lat.toFixed(6);
      getInput("map-lng").value = lng.toFixed(6);
    }
  }

  map.on("click", (e) => {
    const { lat, lng } = e.latlng;
    if (marker) marker.setLatLng([lat, lng]);
    else {
      marker = L.marker([lat, lng], { draggable: true }).addTo(map);
      marker.on("dragend", updateLatLngInputs);
    }
    updateLatLngInputs();
  });

  window.setMarkerFromData = function (lat, lng) {
    if (!lat || !lng) return;
    const parsedLat = parseFloat(lat);
    const parsedLng = parseFloat(lng);
    map.setView([parsedLat, parsedLng], 13);
    if (!marker) {
      marker = L.marker([parsedLat, parsedLng], { draggable: true }).addTo(map);
      marker.on("dragend", updateLatLngInputs);
    } else marker.setLatLng([parsedLat, parsedLng]);
    updateLatLngInputs();
  };

function showFlashMessage(type, message, dismissible = true) {
    // Ensure container exists
    let container = document.querySelector('.flash-messages-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'flash-messages-container';
        document.body.appendChild(container);

        // Add styles once
        const style = document.createElement('style');
        style.innerHTML = `
        .flash-messages-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
            width: 100%;
        }
        .flash-message {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding: 16px;
            margin-bottom: 12px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1),0 2px 4px rgba(0,0,0,0.06);
            animation: slideInRight 0.3s ease-out;
            background: white;
            border-left: 4px solid;
        }
        .flash-message__content {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            flex: 1;
        }
        .flash-message__icon {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .flash-message__text {
            flex: 1;
            font-size: 14px;
            line-height: 1.5;
            color: #111928;
        }
        .flash-message__close {
            flex-shrink: 0;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            margin-left: 12px;
            color: inherit;
            opacity: 0.6;
            transition: opacity 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .flash-message__close:hover { opacity: 1; }
        .flash-message--success { border-left-color: #10b981; background-color: #f0fdf4; }
        .flash-message--error { border-left-color: #b40000; background-color: #fef2f2; }
        .flash-message--warning { border-left-color: #f59e0b; background-color: #fffbeb; }
        .flash-message--info { border-left-color: #324ED8; background-color: #eff6ff; }
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @media (max-width: 640px) {
            .flash-messages-container { top: 10px; right: 10px; left: 10px; max-width: none; }
        }`;
        document.head.appendChild(style);
    }

    // Icons
    const icons = {
        success: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
        error: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
        warning: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        info: '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
    };

    // Create message element
    const msg = document.createElement('div');
    msg.className = `flash-message flash-message--${type}`;
    msg.setAttribute('role', 'alert');
    msg.setAttribute('aria-live', 'polite');

    msg.innerHTML = `
        <div class="flash-message__content">
            <span class="flash-message__icon">${icons[type] || icons.info}</span>
            <span class="flash-message__text">${message}</span>
        </div>
        ${dismissible ? `<button class="flash-message__close" aria-label="Dismiss message" onclick="this.parentElement.remove();">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>` : ''}
    `;

    container.appendChild(msg);

    // Auto-dismiss
    setTimeout(() => {
        msg.style.transition = 'opacity 0.3s ease-out, transform 0.3s ease-out';
        msg.style.opacity = '0';
        msg.style.transform = 'translateX(100%)';
        setTimeout(() => msg.remove(), 300);
    }, 5000);
}


});

// #-# START COMMENT BLOCK #-#
// AI Tool used
// dima0050's Link 3
// Gave structure to build upon and translation of ideas into code
// #-# END COMMENT BLOCK #-#