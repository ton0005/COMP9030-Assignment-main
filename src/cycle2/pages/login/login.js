const users = [
  { username: "admin", password: "admin123", role: "admin" },
  { username: "artist", password: "artist123", role: "artist" }
];

const loginForm = document.getElementById("login-form");
loginForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;

  const user = users.find(u => u.username === username && u.password === password);

  if (user) {
    localStorage.setItem("loggedInUser", JSON.stringify(user));
    window.location.href = "/src/cycle2/index.html";
  } else {
    document.getElementById("login-error").textContent = "Invalid username or password";
  }
});

// Toggle password visibility
document.querySelectorAll(".toggle-password").forEach(btn => {
  btn.addEventListener("click", () => {
    const targetId = btn.getAttribute("data-target");
    const input = document.getElementById(targetId);
    const svg = btn.querySelector("svg");

    if (!input || !svg) return;

    if (input.type === "password") {
      input.type = "text";
      // eye-off icon
      svg.innerHTML = `
        <path d="M17.94 17.94A10.06 10.06 0 0112 19c-4.48 0-8.27-2.94-9.54-7a9.96 
                 9.96 0 012.68-4.13M9.88 9.88A3 3 0 0012 15a3 3 0 002.12-5.12M3 3l18 18" 
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>`;
    } else {
      input.type = "password";
      // eye icon
      svg.innerHTML = `
        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 
                 8.268 2.943 9.542 7-1.274 4.057-5.064 
                 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        <circle cx="12" cy="12" r="3"/>`;
    }
  });
});


/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 2
Provided translation of ideas into code
#-# END COMMENT BLOCK #-# */