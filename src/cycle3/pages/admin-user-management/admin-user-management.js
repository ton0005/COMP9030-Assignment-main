class UserManager {
  constructor() {
    this.apiUrl = './admin-user-management.inc.php';
    this.users = [];
    this.hideModals();
    this.fetchUsers();
    this.bindEvents();
  }

  hideModals() {
    const modals = ['addModal', 'editModal', 'deleteModal'];
    modals.forEach((id) => {
      const modal = document.getElementById(id);
      if (modal) {
        modal.style.display = 'none';
      }
    });
  }

  async apiRequest(method, data = null) {
    try {
      let url = this.apiUrl;
      const options = {
        method,
        headers: { 'Content-Type': 'application/json' },
      };

      if (data && method === 'DELETE') {
        const params = new URLSearchParams(data).toString();
        url += `?${params}`;
      } else if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
      }

      const response = await fetch(url, options);
      const text = await response.text();

      let result;
      try {
        result = JSON.parse(text);
      } catch (e) {
        throw new Error(
          text || `HTTP ${response.status} ${response.statusText}`
        );
      }

      if (!response.ok) {
        throw new Error(
          result.error || `HTTP ${response.status} ${response.statusText}`
        );
      }

      if (!result.success) {
        throw new Error(result.error || 'Operation failed');
      }

      return result;
    } catch (error) {
      console.error(`Error in ${method} request:`, error);
      throw error;
    }
  }

  async fetchUsers() {
    try {
      const result = await this.apiRequest('GET');
      this.users = result.users;
      this.renderUserTable();
    } catch (error) {
      alert('Failed to load users: ' + error.message);
    }
  }

  bindEvents() {
    document
      .querySelector('.button-submissions-review')
      ?.addEventListener('click', () => this.showAddModal());
    document
      .querySelector('.search-input')
      ?.addEventListener('input', (e) => this.filterUsers(e.target.value));
    document
      .querySelector('.search-select')
      ?.addEventListener('change', (e) => this.filterByRole(e.target.value));

    const tbody = document.querySelector('#artworks-table tbody');
    tbody?.addEventListener('click', (e) => {
      const button = e.target.closest('button');
      if (!button) return;
      const row = button.closest('tr');
      const id = parseInt(row.dataset.userId);
      console.log('Button clicked:', button.className, 'User ID:', id);
      if (button.classList.contains('btn-edit')) {
        console.log('Calling editUser for ID:', id);
        this.editUser(id);
      }
      if (button.classList.contains('btn-delete')) {
        console.log('Calling deleteUser for ID:', id);
        this.deleteUser(id);
      }
    });

    document
      .querySelectorAll(
        '.close, #cancelAddBtn, #cancelEditBtn, #cancelDeleteBtn'
      )
      .forEach((btn) =>
        btn.addEventListener('click', () => this.closeAllModals())
      );
    ['addModal', 'editModal', 'deleteModal'].forEach((id) => {
      const modal = document.getElementById(id);
      if (modal)
        window.addEventListener('click', (e) => {
          if (e.target === modal) this.closeAllModals();
        });
    });

    document
      .getElementById('saveAddBtn')
      ?.addEventListener('click', () => this.saveAdd());
    document
      .getElementById('saveEditBtn')
      ?.addEventListener('click', () => this.saveEdit());
    document
      .getElementById('confirmDeleteBtn')
      ?.addEventListener('click', () => this.confirmDelete());
  }

  renderUserTable() {
    const tbody = document.querySelector('#artworks-table tbody');

    if (this.users.length === 0) {
      tbody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #666;">
                        No users found.
                    </td>
                </tr>`;
      return;
    }

    tbody.innerHTML = this.users
      .map((user) => {
        const defaultAvatar = '../../shared/assets/avater.png';
        const avatarUrl =
          user.avatar_url && user.avatar_url.trim() !== ''
            ? user.avatar_url
            : defaultAvatar;

        const status =
          user.is_admin == 1 || user.is_admin === '1' ? 'Admin' : 'User';

        const roleClass = user.role === 'Artist' ? 'artist' : 'general';
        const roleText = user.role || 'General Public';

        return `
                <tr data-user-id="${user.id}">
                    <td><input type="checkbox"/></td>
                    <td class="name-with-avatar">
                        <img src="${this.escapeHtml(avatarUrl)}"
                             class="table-artwork"
                             alt="${this.escapeHtml(user.full_name)}"
                             onerror="this.src='${defaultAvatar}'"/>
                        <div>
                            <span>${this.escapeHtml(user.full_name)}</span>
                            <small>${this.escapeHtml(user.email)}</small>
                            <small>${this.escapeHtml(user.mobile || 'N/A')}</small>
                            <small>${this.escapeHtml(user.address || 'N/A')}</small>
                        </div>
                    </td>
                    <td>${user.id}</td>
                    <td><span class="tag ${roleClass}">${this.escapeHtml(
          roleText
        )}</span></td>
                    <td>${status}</td>
                    <td>${this.formatDate(user.created_at)}</td>
                    <td class="actions">
                        <button class="btn-small btn-edit">Edit</button>
                        <button class="btn-small btn-delete">Delete</button>
                    </td>
                </tr>
            `;
      })
      .join('');
  }

  showAddModal() {
    document.getElementById('addModal').style.display = 'block';
    document.getElementById('addEmail').value = '';
    document.getElementById('addFullName').value = '';
    document.getElementById('addMobile').value = '';
    document.getElementById('addAddress').value = '';
    document.getElementById('addPassword').value = '';
    document.getElementById('addRole').value = 'General Public';
  }

  async saveAdd() {
    const email = document.getElementById('addEmail').value.trim();
    const fullName = document.getElementById('addFullName').value.trim();
    const mobile = document.getElementById('addMobile').value.trim();
    const address = document.getElementById('addAddress').value.trim();
    const password = document.getElementById('addPassword').value.trim();
    const role = document.getElementById('addRole').value;

    if (!email || !fullName || !password) {
      alert('Please fill in all required fields');
      return;
    }

    try {
      await this.apiRequest('POST', {
        email,
        full_name: fullName,
        mobile,
        address,
        password,
        role,
        is_admin: false,
      });

      await this.fetchUsers();
      this.closeAllModals();
      alert('User added successfully');
    } catch (error) {
      alert('Failed to add user: ' + error.message);
    }
  }

  editUser(id) {
    console.log('editUser called with ID:', id, 'Type:', typeof id);
    console.log('Users array:', this.users);
    const user = this.users.find((u) => u.id == id);
    console.log('Found user:', user);
    if (!user) {
      console.error('User not found for ID:', id);
      return;
    }

    document.getElementById('editUserId').value = id;
    document.getElementById('editEmail').value = user.email;
    document.getElementById('editFullName').value = user.full_name;
    document.getElementById('editMobile').value = user.mobile || '';
    document.getElementById('editAddress').value = user.address || '';
    document.getElementById('editRole').value = user.role;

    const editModal = document.getElementById('editModal');
    console.log('Edit modal element:', editModal);
    editModal.style.display = 'block';
    console.log('Edit modal display set to:', editModal.style.display);
  }

  async saveEdit() {
    const id = parseInt(document.getElementById('editUserId').value);
    const email = document.getElementById('editEmail').value.trim();
    const fullName = document.getElementById('editFullName').value.trim();
    const mobile = document.getElementById('editMobile').value.trim();
    const address = document.getElementById('editAddress').value.trim();
    const role = document.getElementById('editRole').value;

    if (!email || !fullName) {
      alert('Please fill in all required fields');
      return;
    }

    try {
      await this.apiRequest('PUT', {
        id,
        email,
        full_name: fullName,
        mobile,
        address,
        role,
        is_admin: false,
      });

      await this.fetchUsers();
      this.closeAllModals();
      alert('User updated successfully');
    } catch (error) {
      alert('Failed to update user: ' + error.message);
    }
  }

  deleteUser(id) {
    const user = this.users.find((u) => u.id == id);
    if (!user) {
      alert('Error: User not found. Please refresh the page.');
      return;
    }
    const deleteModal = document.getElementById('deleteModal');
    document.getElementById('deleteUserName').textContent = user.full_name;
    deleteModal.style.display = 'block';
    document.getElementById('confirmDeleteBtn').dataset.userId = id;
  }

  async confirmDelete() {
    const id = parseInt(
      document.getElementById('confirmDeleteBtn').dataset.userId
    );

    try {
      await this.apiRequest('DELETE', { id });

      await this.fetchUsers();
      this.closeAllModals();
      alert('User deleted successfully');
    } catch (error) {
      alert('Failed to delete user: ' + error.message);
    }
  }

  closeAllModals() {
    document.getElementById('addModal').style.display = 'none';
    document.getElementById('editModal').style.display = 'none';
    document.getElementById('deleteModal').style.display = 'none';
  }

  // search and filter
  filterUsers(searchText) {
    const tbody = document.querySelector('#artworks-table tbody');
    const rows = tbody.querySelectorAll('tr[data-user-id]');
    const query = searchText.toLowerCase().trim();

    let visibleCount = 0;

    rows.forEach((row) => {
      const cells = row.querySelectorAll('td');
      const name = cells[1].textContent.toLowerCase();
      const id = cells[2].textContent.toLowerCase();

      if (query === '' || name.includes(query) || id.includes(query)) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    const noResultsRow = tbody.querySelector('.no-results-row');
    if (noResultsRow) {
      noResultsRow.remove();
    }

    if (visibleCount === 0 && query !== '') {
      const noResultsHtml = `
                <tr class="no-results-row">
                    <td colspan="7" style="text-align: center; padding: 20px; color: #666;">
                        No users found matching "${this.escapeHtml(searchText)}"
                    </td>
                </tr>
            `;
      tbody.insertAdjacentHTML('beforeend', noResultsHtml);
    }
  }

  filterByRole(role) {
    if (role === 'Role') {
      this.renderUserTable();
      return;
    }

    const tbody = document.querySelector('#artworks-table tbody');
    const rows = tbody.querySelectorAll('tr[data-user-id]');

    rows.forEach((row) => {
      const cells = row.querySelectorAll('td');
      const userRole = cells[3].textContent.trim();

      if (userRole === role) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
    });
  }

  escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
}

let userManager;

document.addEventListener('DOMContentLoaded', () => {
  userManager = new UserManager();
});
