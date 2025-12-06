export function initSearchWithFilter() {
  const dropdown = document.querySelector(".filter-dropdown");
  const options = document.querySelector(".filter-options");
  const selectedFilter = document.getElementById("selected-filter");

  if (!dropdown || !options || !selectedFilter) return;

  // Toggle dropdown visibility
  dropdown.addEventListener("click", (e) => {
    e.stopPropagation();
    options.style.display = options.style.display === "block" ? "none" : "block";
  });

  // Select an option and immediately close dropdown
  options.querySelectorAll("li").forEach((item) => {
    item.addEventListener("click", (e) => {
      e.stopPropagation();
      selectedFilter.textContent = item.dataset.value;
      options.style.display = "none"; // CLOSE DROPDOWN
    });
  });

  // Close dropdown when clicking outside
  document.addEventListener("click", () => {
    options.style.display = "none";
  });
}
