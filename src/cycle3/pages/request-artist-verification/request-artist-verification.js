const form = document.getElementById("artist-verification-form");
const errorDiv = document.getElementById("artist-error");
const successDiv = document.getElementById("artist-success");

// Cancel button
// document.getElementById("cancel").addEventListener("click", () => {
//   window.location.href = "../dashboard/dashboard.php";
// });

// Inline validation
const fields = ["website", "instagram", "twitter", "country"];

function validateField(id) {
  const input = document.getElementById(id);
  const value = input?.value.trim() || "";
  if (id === "country" && !value) return "Country is required.";
  return "";
}

function showError(id, message) {
  const small = document.getElementById(`err-${id}`);
  const input = document.getElementById(id);
  if (message) {
    input.classList.add("invalid");
    small.textContent = message;
  } else {
    input.classList.remove("invalid");
    small.textContent = "";
  }
}

// Attach live validation
fields.forEach(id => {
  const input = document.getElementById(id);
  if (!input) return;
  input.addEventListener("input", () => showError(id, validateField(id)));
  input.addEventListener("blur", () => showError(id, validateField(id)));
});

// Submit form
form.addEventListener("submit", async e => {
  e.preventDefault();
  errorDiv.textContent = "";
  successDiv.textContent = "";

  let hasError = false;
  fields.forEach(id => {
    const msg = validateField(id);
    showError(id, msg);
    if (msg) hasError = true;
  });

  if (hasError) {
    errorDiv.textContent = "Please fix the highlighted errors.";
    return;
  }

  const formData = new FormData(form);

  try {
    const response = await fetch("./request-artist-verification.php", {
      method: "POST",
      body: formData
    });

    const text = await response.text();
    console.log("Server response:", text);

    let result;
    try { result = JSON.parse(text); } catch { result = null; }

    if (result?.success) {
      successDiv.textContent = result.message || "Request submitted successfully!";
      form.reset();

    //   setTimeout(() => {
    //     window.location.href = "../dashboard/dashboard.php";
    //   }, 2000);
    } else {
      errorDiv.textContent = result?.message || "Submission failed.";
    }
  } catch (err) {
    console.error("Fetch error:", err);
    errorDiv.textContent = "An unexpected error occurred.";
  }
});

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Provided translation of ideas into code
#-# END COMMENT BLOCK #-# */