// Dummy user data
import { userList } from "../../shared/js/users.js";

// Render table
export function renderUserTable(data) {
  const tbody = document.querySelector("#artworks-table tbody");
  tbody.innerHTML = "";

  data.forEach(user => {
    const isDraft = user.submission === "Draft";
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td><input type="checkbox"/></td>
       <td class="name-with-avatar">
        <img src="${user.image}" class="table-artwork" alt="${user.name}"/> ${user.name}
      </td>
      <td>${user.userId}</td>
      <td>${user.role}</td>
      <td>${user.status}</td>
      <td>${user.lastLogin}</td>
      <td class="actions">
        <button class="btn-small btn-edit">Edit</button>
        <button class="btn-small btn-delete">Delete</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// Initialize page
document.addEventListener("DOMContentLoaded", () => {
  renderUserTable(userList);
  document.querySelector("#search-input").addEventListener("input", applyFilters);
});