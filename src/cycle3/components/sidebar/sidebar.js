export function initSidebarToggle() {
  const sidebar = document.getElementById("sidebar");
  const dashboardToggleDesktop = document.getElementById("dashboardToggle");
  const dashboardToggleMobile = document.getElementById("dashboardToggleMobile");
  const mobilePanel = document.querySelector(".navbar__mobile-panel");

  if (!sidebar) return;

  const user = window.loggedInUser || null;

  // Hide all role sections initially
  sidebar.querySelectorAll("[data-role]").forEach((el) => (el.style.display = "none"));

  if (!user || !user.user_id) {
    sidebar.style.display = "none";
    return;
  }

  // Determine role from PHP session
  let role = user.role || "user"; // 'admin', 'artist', or 'user'

  // Detect dashboard context
  const isDashboardPage =
    document.body.classList.contains("dashboard-page") || role === "admin";

  // Keep sidebar visible for logged-in users
  sidebar.style.display = "block";

  // Show menu items relevant to this role
  sidebar.querySelectorAll(`[data-role="${role}"]`).forEach((el) => {
    el.style.display = "block";
  });

  // Sidebar open behavior
  if (role === "admin" || ((role === "artist" || role === "user") && isDashboardPage)) {
    sidebar.classList.add("open");
    document.body.classList.add("dashboard-active");
  }

  // Toggle behavior for artists/users on non-dashboard pages
  if ((role === "artist" || role === "user") && !isDashboardPage) {
    const toggleSidebar = () => {
      sidebar.classList.toggle("open");
      document.body.classList.toggle("dashboard-active");
      if (mobilePanel?.classList.contains("show")) {
        mobilePanel.classList.remove("show");
      }
    };
    dashboardToggleDesktop?.addEventListener("click", toggleSidebar);
    dashboardToggleMobile?.addEventListener("click", toggleSidebar);
  }
}


/* #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 1
Improvement of existing js
#-# END COMMENT BLOCK #-# */