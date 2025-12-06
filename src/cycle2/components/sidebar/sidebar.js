
// sidebar.js
export function initSidebarToggle() {
  const sidebar = document.getElementById("sidebar");
  const dashboardToggleDesktop = document.getElementById("dashboardToggle");
  const dashboardToggleMobile = document.getElementById("dashboardToggleMobile");
  const mobilePanel = document.querySelector('.navbar__mobile-panel');

  const user = JSON.parse(localStorage.getItem("loggedInUser"));
  if (!sidebar) return;

  // Hide all role sections initially
  sidebar.querySelectorAll('[data-role]').forEach(el => el.style.display = "none");

  if (!user) {
    sidebar.style.display = "none";
    return;
  }

  // ✅ Detect dashboard pages
  const isDashboardPage =   document.body.classList.contains("dashboard-page") ||
  (user.role === "admin");

  // Always keep the sidebar in the DOM for logged-in users
  sidebar.style.display = "block";

  // Show the correct role’s menu items
  sidebar.querySelectorAll(`[data-role="${user.role}"]`).forEach(el => {
    el.style.display = "block";
  });

  if (user.role === "admin" || (user.role === "artist" && isDashboardPage)) {
    // Auto-open sidebar on dashboard pages
    sidebar.classList.add("open");
    document.body.classList.add("dashboard-active");
  }

  // Artist toggle behavior (only needed for non-dashboard pages)
  if (user.role === "artist" && !isDashboardPage) {
    const toggleArtistSidebar = () => {
      sidebar.classList.toggle("open");
      document.body.classList.toggle("dashboard-active");
      if (mobilePanel?.classList.contains("show")) mobilePanel.classList.remove("show");
    };
    if (dashboardToggleDesktop) dashboardToggleDesktop.addEventListener("click", toggleArtistSidebar);
    if (dashboardToggleMobile) dashboardToggleMobile.addEventListener("click", toggleArtistSidebar);
  }
}

/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 1
Provided dynamic interaction samples
#-# END COMMENT BLOCK #-# */