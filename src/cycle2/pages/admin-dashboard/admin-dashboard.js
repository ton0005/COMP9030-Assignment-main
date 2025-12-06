(function checkAdminAuth() {
  try {    
    let user = null;
    
    const localLoggedInUser = localStorage.getItem("loggedInUser");
    if (localLoggedInUser) {
      try {
        user = JSON.parse(localLoggedInUser);
      } catch (e) {
        console.error("Error getting user:", e);
      }
    }
    
    if (!user) {
      const sessionLoggedInUser = sessionStorage.getItem("loggedInUser");
      if (sessionLoggedInUser) {
        try {
          user = JSON.parse(sessionLoggedInUser);
        } catch (e) {
          console.error("Error getting user:", e);
        }
      }
    }
    
    console.log("User found:", user);
    
    if (!user) {
      console.log("User not found.");
      window.location.replace("/src/cycle2/pages/login/login.html"); // login page
      return;
    }
    
    if (user.role !== "admin") {
      console.log("User is not admin.");
      window.location.replace("/src/cycle2/index.html"); // home page
      return;
    }
    console.log("User granted.");
  } catch (error) {
    console.error("Error:", error);
    window.location.replace("/src/cycle2/pages/login/login.html"); // login page
  }
})();

document.addEventListener('DOMContentLoaded', function() {
  console.log("Loading success");
});
