const registerForm = document.getElementById("register-form");
const errorDiv = document.getElementById("register-error");
const successDiv = document.getElementById("register-success");
const successPopup = document.getElementById("success-popup");
const popupMessage = document.getElementById("popup-message");

const FIELD_IDS = [
  "reg-firstname",
  "reg-lastname",
  "reg-email",
  "reg-username",
  "reg-password",
  "reg-confirm"
];

const TERMS_ID = "reg-terms";

// ------------------- Toggle Password Visibility -------------------
document.querySelectorAll(".toggle-password").forEach(button => {
  button.addEventListener("click", () => {
    const targetId = button.dataset.target;
    const input = document.getElementById(targetId);
    const svg = button.querySelector("svg");

    if (!input || !svg) return;

    const isPassword = input.type === "password";
    input.type = isPassword ? "text" : "password";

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
      if (value.length < 2) return "At least 2 characters.";
      return "";

    case "reg-email":
      if (!value) return "Email is required.";
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return "Please enter a valid email address.";
      return "";

    case "reg-username":
      if (!value) return "Username is required.";
      if (value.length < 4) return "Username must be at least 4 characters.";
      if (!/^[A-Za-z0-9._-]+$/.test(value)) return "Username can contain letters, numbers, ., _, -";
      return "";

    case "reg-password":
      if (!value) return "Password is required.";
      if (value.length < 6) return "Password must be at least 6 characters.";
      if (!/[A-Z]/.test(value) || !/[0-9]/.test(value)) return "Password must include an uppercase letter and a number.";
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
    document.getElementById(TERMS_ID)?.setAttribute("aria-invalid", "true");
  } else {
    formGroup?.classList.remove("invalid");
    if (small) small.textContent = "";
    document.getElementById(TERMS_ID)?.removeAttribute("aria-invalid");
  }
}

// ------------------- Real-Time Validation -------------------
FIELD_IDS.forEach(id => {
  const input = document.getElementById(id);
  if (!input) return;

  input.addEventListener("input", () => {
    const error = validateField(id);
    showInlineError(input, error);

    if (id === "reg-password") {
      const confirmEl = document.getElementById("reg-confirm");
      if (confirmEl?.value) {
        showInlineError(confirmEl, validateField("reg-confirm"));
      }
    }
  });

  input.addEventListener("blur", () => {
    showInlineError(input, validateField(id));
  });
});

// ------------------- Artist Inline Validation -------------------
function validateArtistField(id) {
    const value = document.getElementById(id).value.trim();
    if (!value) return "This field is required.";
    if (id === "contact" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        return "Please enter a valid email address.";
    }
    return "";
}

// Inline validation
["bio", "contact"].forEach(id => {
    const input = document.getElementById(id);
    if (!input) return;

    input.addEventListener("input", () => {
        const error = validateArtistField(id);
        showInlineError(input, error);
    });

    input.addEventListener("blur", () => {
        const error = validateArtistField(id);
        showInlineError(input, error);
    });
});

// ------------------- Form Submission -------------------
registerForm.addEventListener("submit", (e) => {
    e.preventDefault();
    errorDiv.textContent = "";
    successDiv.textContent = "";

    let hasError = false;

    FIELD_IDS.forEach(id => {
        const input = document.getElementById(id);
        const error = validateField(id);
        showInlineError(input, error);
        if (error) hasError = true;
    });

    const termsError = validateTerms();
    showTermsError(termsError);
    if (termsError) hasError = true;

    // === Artist extra validation ===
    const artistCheckbox = document.getElementById("artist-request-checkbox");

    if (artistCheckbox.checked) {
        const bio = document.getElementById("bio").value.trim();
        const contact = document.getElementById("contact").value.trim();

        if (!bio) {
            const bioGroup = document.getElementById("bio-group");
            bioGroup.classList.add("invalid");
            document.getElementById("err-bio").textContent = "Please tell us about yourself.";
            hasError = true;
        }

        if (!contact) {
            const contactGroup = document.getElementById("contact-group");
            contactGroup.classList.add("invalid");
            document.getElementById("err-contact").textContent = "Please provide a contact email.";
            hasError = true;
        }
    }


    if (hasError) {
        errorDiv.textContent = "Please fix the errors above.";
        return;
    }

    const newUser = {
        firstName: document.getElementById("reg-firstname").value.trim(),
        lastName: document.getElementById("reg-lastname").value.trim(),
        email: document.getElementById("reg-email").value.trim(),
        username: document.getElementById("reg-username").value.trim(),
        password: document.getElementById("reg-password").value.trim(),
        role: artistCheckbox.checked ? "artist" : "general",
        biography: artistCheckbox.checked ? document.getElementById("bio")?.value.trim() : "",
        portfolio: artistCheckbox.checked ? document.getElementById("portfolio")?.value.trim() : "",
        contact: artistCheckbox.checked ? document.getElementById("contact")?.value.trim() : "",
        phone: artistCheckbox.checked ? document.getElementById("phone")?.value.trim() : ""
    };

    const users = JSON.parse(localStorage.getItem("users")) || [];
    if (users.some(u => u.username === newUser.username)) {
        showInlineError(document.getElementById("reg-username"), "Username already taken.");
        errorDiv.textContent = "Username already taken.";
        return;
    }
    if (users.some(u => u.email === newUser.email)) {
        showInlineError(document.getElementById("reg-email"), "Email already registered.");
        errorDiv.textContent = "Email already registered.";
        return;
    }

    users.push(newUser);
    localStorage.setItem("users", JSON.stringify(users));

    popupMessage.textContent = "Registration successful! Redirecting to login...";
    successPopup.style.display = "flex";

    registerForm.reset();
    FIELD_IDS.forEach(id => {
        const el = document.getElementById(id);
        if (el) showInlineError(el, "");
    });
    showTermsError("");

    setTimeout(() => {
        successPopup.style.display = "none";
        window.location.href = "../login/login.html";
    }, 2000);
});


document.addEventListener("DOMContentLoaded", function () {
    const artistCheckbox = document.getElementById("artist-request-checkbox");
    const artistFields = document.getElementById("artist-verification-section");

    artistCheckbox.addEventListener("change", function () {
        artistFields.style.display = artistCheckbox.checked ? "block" : "none";
    });
});

// Inline validation for Artist Verification fields
document.getElementById("bio")?.addEventListener("input", () => {
    const bio = document.getElementById("bio").value.trim();
    const bioGroup = document.getElementById("bio-group");
    if (bio) {
        bioGroup.classList.remove("invalid");
        document.getElementById("err-bio").textContent = "";
    }
});

document.getElementById("contact")?.addEventListener("input", () => {
    const contact = document.getElementById("contact").value.trim();
    const contactGroup = document.getElementById("contact-group");
    if (contact) {
        contactGroup.classList.remove("invalid");
        document.getElementById("err-contact").textContent = "";
    }
});

// #-# START COMMENT BLOCK #-#
// AI Tool used
// dima0050's Link 3
// Gave structure to build upon
// #-# END COMMENT BLOCK #-#