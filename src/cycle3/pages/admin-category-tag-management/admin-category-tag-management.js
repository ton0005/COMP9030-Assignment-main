class CategoryManager {
    constructor() {
        this.apiUrl = './admin-category-tag-management.inc.php';
        this.csrfToken = this.getCSRFToken();
        this.loadItems();
        this.bindEvents();
    }

    getCSRFToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    async apiRequest(method, data) {
        try {
            const requestData = {
                ...data,
                csrf_token: this.csrfToken
            };

            const response = await fetch(this.apiUrl, {
                method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(requestData)
            });

            const result = await response.json();

            if (!result.success) {
                throw new Error(result.error || 'Operation failed');
            }

            return result;
        } catch (error) {
            console.error(`Error in ${method} request:`, error);
            throw error;
        }
    }

    loadItems() {
        this.categories = [];
        const rows = document.querySelectorAll('#categoriesTableBody tr[data-category-id]');

        rows.forEach(row => {
            const columns = row.querySelectorAll('td');
            this.categories.push({
                id: parseInt(row.dataset.categoryId),
                name: columns[0].textContent.trim(),
                description: columns[1].textContent.trim()
            });
        });

        this.nextId = this.categories.length > 0
            ? Math.max(...this.categories.map(c => c.id)) + 1
            : 1;
    }

    bindEvents() {
        // Add category events
        const addCategory = () => this.addCategory();
        document.getElementById('addCategoryBtn')?.addEventListener('click', addCategory);

        // Enter key for inputs
        ['newCategoryName', 'newCategoryDescription'].forEach(id => {
            document.getElementById(id)?.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') addCategory();
            });
        });

        // Search
        const searchInput = document.getElementById('searchInput');
        searchInput?.addEventListener('input', (e) => this.filterCategories(e.target.value));

        // Table actions (event delegation)
        document.getElementById('categoriesTableBody')?.addEventListener('click', (e) => {
            const button = e.target.closest('button');
            if (!button) return;

            const id = parseInt(button.dataset.id);
            if (button.classList.contains('edit-btn')) {
                this.editCategory(id);
            } else if (button.classList.contains('delete-btn')) {
                this.deleteCategory(id);
            }
        });

        // Modal events
        document.querySelectorAll('.close, #cancelEditBtn, #cancelDeleteBtn')
            .forEach(btn => btn.addEventListener('click', () => this.closeAll()));

        // Close modals on background click
        ['editModal', 'deleteModal'].forEach(id => {
            const modal = document.getElementById(id);
            window.addEventListener('click', (e) => {
                if (e.target === modal) this.closeAll();
            });
        });

        // Modal action buttons
        document.getElementById('saveEditBtn')?.addEventListener('click', () => this.saveEdit());
        document.getElementById('confirmDeleteBtn')?.addEventListener('click', () => this.confirmDelete());
    }

    async addCategory() {
        const nameInput = document.getElementById('newCategoryName');
        const descriptionInput = document.getElementById('newCategoryDescription');
        const name = nameInput.value.trim();
        const description = descriptionInput.value.trim();

        if (!name) {
            alert('Please enter a category name');
            return;
        }

        if (this.categories.some(cat => cat.name.toLowerCase() === name.toLowerCase())) {
            alert('Category with this name already exists');
            return;
        }

        try {
            const result = await this.apiRequest('POST', { name, description });

            this.categories.unshift({
                id: result.category.id,
                name: result.category.name,
                description: result.category.description || 'No description'
            });

            nameInput.value = '';
            descriptionInput.value = '';
            this.reloadCategoryList();
            alert('Category added successfully');
        } catch (error) {
            alert('Failed to add category: ' + error.message);
        }
    }

    editCategory(id) {
        const category = this.categories.find(cat => cat.id === id);
        if (!category) return;

        document.getElementById('editCategoryId').value = id;
        document.getElementById('editCategoryName').value = category.name;
        document.getElementById('editCategoryDescription').value = category.description;
        document.getElementById('editModal').style.display = 'block';
    }

    async saveEdit() {
        const id = parseInt(document.getElementById('editCategoryId').value);
        const name = document.getElementById('editCategoryName').value.trim();
        const description = document.getElementById('editCategoryDescription').value.trim();

        if (!name) {
            alert('Please enter a category name');
            return;
        }

        const existingCategory = this.categories.find(cat =>
            cat.name.toLowerCase() === name.toLowerCase() && cat.id !== id
        );

        if (existingCategory) {
            alert('Category with this name already exists');
            return;
        }

        try {
            await this.apiRequest('PUT', { id, name, description });

            const category = this.categories.find(cat => cat.id === id);
            if (category) {
                category.name = name;
                category.description = description || 'No description';
                this.reloadCategoryList();
                this.closeAll();
                alert('Category updated successfully');
            }
        } catch (error) {
            alert('Failed to update category: ' + error.message);
        }
    }

    deleteCategory(id) {
        const category = this.categories.find(cat => cat.id === id);
        if (!category) return;

        document.getElementById('deleteCategoryName').textContent = category.name;
        document.getElementById('deleteModal').style.display = 'block';
        document.getElementById('confirmDeleteBtn').dataset.categoryId = id;
    }

    async confirmDelete() {
        const id = parseInt(document.getElementById('confirmDeleteBtn').dataset.categoryId);

        try {
            await this.apiRequest('DELETE', { id });

            this.categories = this.categories.filter(cat => cat.id !== id);
            this.reloadCategoryList();
            this.closeAll();
            alert('Category deleted successfully');
        } catch (error) {
            alert('Failed to delete category: ' + error.message);
        }
    }

    reloadCategoryList() {
        const tbody = document.getElementById('categoriesTableBody');

        if (this.categories.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px; color: #666;">
                        No categories found. Add your first category using the form above.
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = this.categories.map(cat => `
            <tr data-category-id="${cat.id}">
                <td>${this.escapeHtml(cat.name)}</td>
                <td>${this.escapeHtml(cat.description)}</td>
                <td class="actions">
                    <button class="btn btn-small btn-primary edit-btn" data-id="${cat.id}">Edit</button>
                    <button class="btn btn-small btn-danger delete-btn" data-id="${cat.id}">Delete</button>
                </td>
            </tr>
        `).join('');
    }

    closeAll() {
        document.getElementById('editModal').style.display = 'none';
        document.getElementById('deleteModal').style.display = 'none';
    }

    filterCategories(txtSearch) {
        const tbody = document.getElementById('categoriesTableBody');
        const rows = tbody.querySelectorAll('tr[data-category-id]');
        const query = txtSearch.toLowerCase().trim();

        let visibleCount = 0;

        rows.forEach(row => {
            const columns = row.querySelectorAll('td');
            const name = columns[0].textContent.toLowerCase();
            const description = columns[1].textContent.toLowerCase();

            if (query === '' || name.includes(query) || description.includes(query)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Show "no results" message if no categories match
        const noResultsRow = tbody.querySelector('.no-results-row');
        if (noResultsRow) {
            noResultsRow.remove();
        }

        if (visibleCount === 0 && query !== '') {
            const noResultsHtml = `
                <tr class="no-results-row">
                    <td colspan="4" style="text-align: center; padding: 20px; color: #666;">
                        No categories found matching "${this.escapeHtml(txtSearch)}"
                    </td>
                </tr>
            `;
            tbody.insertAdjacentHTML('beforeend', noResultsHtml);
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

let categoryManager;

document.addEventListener('DOMContentLoaded', () => {
    categoryManager = new CategoryManager();
});
