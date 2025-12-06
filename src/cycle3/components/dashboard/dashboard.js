export function initDashboardToggle() {
  const dashboardToggle = document.getElementById("dashboardToggle");
  if (!dashboardToggle) return;

  dashboardToggle.addEventListener("click", () => {
    document.body.classList.toggle("dashboard-active");
    dashboardToggle.textContent = document.body.classList.contains("dashboard-active")
      ? "Exit Dashboard"
      : "Go to Dashboard";
  });
}
