const resetForm = document.getElementById("reset-form");
const resetMessage = document.getElementById("reset-message");

resetForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const email = document.getElementById("reset-email").value.trim();

  let users = JSON.parse(localStorage.getItem("users")) || [];

  if (!email) {
    resetMessage.textContent = "Please enter your email.";
    resetMessage.style.color = "red";
    return;
  }

  const user = users.find(u => u.email === email);

  if (user) {
    resetMessage.style.color = "green";
    resetMessage.textContent = "If this email exists, a reset link has been sent.";
  } else {
    resetMessage.style.color = "var(--danger)";
    resetMessage.textContent = "No account found with this email.";
  }
});
