const registerForm = document.getElementById("register-form");
const errorDiv = document.getElementById("register-error");
const successDiv = document.getElementById("register-success");

const FIELD_IDS = ["reg-firstname", "reg-lastname", "reg-email", "reg-password", "reg-confirm"];
const TERMS_ID = "reg-terms";
const artistFields = document.getElementById("artist-verification-section");

// ------------------- Toggle Password Visibility with Eye Icon -------------------
document.querySelectorAll(".toggle-password").forEach(button => {
  button.addEventListener("click", () => {
    const targetId = button.dataset.target;
    const input = document.getElementById(targetId);
    const svg = button.querySelector("svg");

    if (!input || !svg) return;

    const isPassword = input.type === "password";
    input.type = isPassword ? "text" : "password";

    // Change SVG path for open/closed eye
    svg.innerHTML = isPassword
      ? `<path d="M3 3l18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
         <path d="M10.6 10.6a3 3 0 004.8 4.8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
         <path d="M2.5 12C3.7 8 7 5 12 5c2.0 0 3.9.6 5.6 1.8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>`
      : `<path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
         <circle cx="12" cy="12" r="3"/>`;
  });
});


// ------------------- Validation Functions -------------------
function validateField(id) {
  const input = document.getElementById(id);
  const value = input?.value.trim() || "";

  switch (id) {
    case "reg-firstname":
    case "reg-lastname":
      if (!value) return "This field is required.";
      if (value.length < 2) return "At least 2 characters required.";
      return "";
    case "reg-email":
      if (!value) return "Email is required.";
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return "Enter a valid email.";
      return "";
    case "reg-password":
      if (!value) return "Password is required.";
      if (value.length < 6) return "Password must be at least 6 characters.";
      if (!/[A-Z]/.test(value) || !/[0-9]/.test(value)) return "Include uppercase and number.";
      return "";
    case "reg-confirm":
      const pw = document.getElementById("reg-password")?.value.trim() || "";
      if (!value) return "Please confirm your password.";
      if (value !== pw) return "Passwords do not match.";
      return "";
    default:
      return "";
  }
}

function showInlineError(input, message) {
  const formGroup = input.closest(".form-group");
  const small = formGroup?.querySelector(".error-msg");
  if (message) {
    formGroup?.classList.add("invalid");
    if (small) small.textContent = message;
    input.setAttribute("aria-invalid", "true");
  } else {
    formGroup?.classList.remove("invalid");
    if (small) small.textContent = "";
    input.removeAttribute("aria-invalid");
  }
}

function validateTerms() {
  const checkbox = document.getElementById(TERMS_ID);
  return checkbox?.checked ? "" : "You must agree to the terms and conditions.";
}

function showTermsError(message) {
  const formGroup = document.querySelector(".terms-group");
  const small = formGroup?.querySelector(".error-msg");
  if (message) {
    formGroup?.classList.add("invalid");
    if (small) small.textContent = message;
  } else {
    formGroup?.classList.remove("invalid");
    if (small) small.textContent = "";
  }
}

// ------------------- Inline Real-Time Validation -------------------
FIELD_IDS.forEach(id => {
  const input = document.getElementById(id);
  if (!input) return;

  input.addEventListener("input", () => {
    showInlineError(input, validateField(id));
    if (id === "reg-password") {
      const confirmEl = document.getElementById("reg-confirm");
      if (confirmEl?.value) showInlineError(confirmEl, validateField("reg-confirm"));
    }
  });

  input.addEventListener("blur", () => {
    showInlineError(input, validateField(id));
  });
});

// ------------------- Artist Section Toggle -------------------
document.addEventListener("DOMContentLoaded", () => {
  const artistCheckbox = document.getElementById("artist-request-checkbox");
  artistCheckbox.addEventListener("change", () => {
    artistFields.style.display = artistCheckbox.checked ? "block" : "none";
  });
});

// ------------------- Form Submission -------------------
registerForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  errorDiv.textContent = "";
  successDiv.textContent = "";
  let hasError = false;

  // Validate all fields
  FIELD_IDS.forEach(id => {
    const input = document.getElementById(id);
    const error = validateField(id);
    showInlineError(input, error);
    if (error) hasError = true;
  });

  const termsError = validateTerms();
  showTermsError(termsError);
  if (termsError) hasError = true;

  // Bio
  const bio = document.getElementById("bio")?.value.trim() || "";

  // Artist data
  const artistCheckbox = document.getElementById("artist-request-checkbox");
  let artistData = null;
  if (artistCheckbox.checked) {
    if (!bio) {
      document.getElementById("bio-group").classList.add("invalid");
      document.getElementById("err-bio").textContent = "Please provide a biography.";
      hasError = true;
    }

    artistData = {
      biography: bio,
      website: document.getElementById("website")?.value.trim() || "",
      instagram: document.getElementById("instagram")?.value.trim() || "",
      twitter: document.getElementById("twitter")?.value.trim() || "",
      country: document.getElementById("country")?.value.trim() || ""
    };
  }

  if (hasError) {
    errorDiv.textContent = "Please fix the errors above.";
    return;
  }

  // ------------------- Prepare FormData -------------------
  const formData = new FormData();
  const firstName = document.getElementById("reg-firstname").value.trim();
  const lastName = document.getElementById("reg-lastname").value.trim();
  formData.append("full_name", `${firstName} ${lastName}`);
  formData.append("email", document.getElementById("reg-email").value.trim());
  formData.append("password", document.getElementById("reg-password").value.trim());
  formData.append("bio", bio);
  formData.append("is_artist", artistCheckbox.checked ? 1 : 0);

  if (artistData) {
    Object.entries(artistData).forEach(([key, val]) => formData.append(key, val));
  }

  // ------------------- Send to PHP -------------------
  try {
    const response = await fetch("./register.inc.php", { method: "POST", body: formData });
    const text = await response.text();
    console.log("Server response:", text);

    let result;
    try { result = JSON.parse(text); } catch (err) { result = null; }

    if (result?.success) {
      successDiv.textContent = "Registration successful!";
      registerForm.reset();
      artistFields.style.display = "none";

      // Redirect to login after 1.5 seconds
      setTimeout(() => { window.location.href = "../login/login.php"; }, 1500);
    } else {
      errorDiv.textContent = result?.message || "Registration failed.";
    }
  } catch (err) {
    console.error("Fetch error:", err);
    errorDiv.textContent = "An unexpected error occurred.";
  }
});

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Provided translation of ideas into code and improved initial behaviours.
#-# END COMMENT BLOCK #-# */