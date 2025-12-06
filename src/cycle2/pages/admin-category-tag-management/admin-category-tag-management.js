class CategoryManager {
    constructor() {
        this.categories = [
            { id: 1, name: "Category 1", description: "Description", itemCount: 1 },
            { id: 2, name: "Category 2", description: "Description", itemCount: 2 },
            { id: 3, name: "Category 3", description: "Description", itemCount: 3 },
            { id: 4, name: "Category 4", description: "Description", itemCount: 4 },
            { id: 5, name: "Category 5", description: "Description", itemCount: 5 },
            { id: 6, name: "Category 6", description: "Description", itemCount: 6 },
            { id: 7, name: "Category 7", description: "Description", itemCount: 7 }
        ];
        
        this.nextId = 8;
        
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.renderCategories();
    }
    
    bindEvents() {
        document.getElementById('addCategoryBtn').addEventListener('click', () => {
            this.addCategory();
        });
        
        document.getElementById('newCategoryName').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.addCategory();
            }
        });
        
        document.getElementById('newCategoryDescription').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.addCategory();
            }
        });
        
        this.bindModalEvents();
    }
    
    bindModalEvents() {
        const editModal = document.getElementById('editModal');
        const deleteModal = document.getElementById('deleteModal');
        
        document.querySelectorAll('.close, #cancelEditBtn, #cancelDeleteBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                this.closeModals();
            });
        });
        
        window.addEventListener('click', (e) => {
            if (e.target === editModal || e.target === deleteModal) {
                this.closeModals();
            }
        });
        
        document.getElementById('saveEditBtn').addEventListener('click', () => {
            this.saveEdit();
        });
        
        document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
            this.confirmDelete();
        });
    }
    
    addCategory() {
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
        
        const newCategory = {
            id: this.nextId++,
            name: name,
            description: description || 'No description',
            itemCount: 0
        };
        
        this.categories.unshift(newCategory);
        
        nameInput.value = '';
        descriptionInput.value = '';
        
        this.renderCategories();
    }
    
    editCategory(id) {
        const category = this.categories.find(cat => cat.id === id);
        if (!category) return;
        
        document.getElementById('editCategoryId').value = id;
        document.getElementById('editCategoryName').value = category.name;
        document.getElementById('editCategoryDescription').value = category.description;
        
        document.getElementById('editModal').style.display = 'block';
    }
    
    saveEdit() {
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
        
        const categoryIndex = this.categories.findIndex(cat => cat.id === id);
        if (categoryIndex !== -1) {
            this.categories[categoryIndex].name = name;
            this.categories[categoryIndex].description = description || 'No description';
            
            this.renderCategories();
            this.closeModals();
        }
    }
    
    deleteCategory(id) {
        const category = this.categories.find(cat => cat.id === id);
        if (!category) return;
        
        document.getElementById('deleteCategoryName').textContent = category.name;
        document.getElementById('deleteModal').style.display = 'block';
        document.getElementById('confirmDeleteBtn').dataset.categoryId = id;
    }
    
    confirmDelete() {
        const id = parseInt(document.getElementById('confirmDeleteBtn').dataset.categoryId);
        this.categories = this.categories.filter(cat => cat.id !== id);
        
        this.renderCategories();
        this.closeModals();
    }
    
    renderCategories() {
        const tbody = document.getElementById('categoriesTableBody');
        tbody.innerHTML = '';
        
        if (this.categories.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="empty-state">
                        <h3>No categories found</h3>
                        <p>Add your first category using the form above.</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        this.categories.forEach(category => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${this.escapeHtml(category.name)}</td>
                <td>${this.escapeHtml(category.description)}</td>
                <td>${category.itemCount}</td>
                <td class="actions">
                    <button class="btn-small btn-edit" onclick="categoryManager.editCategory(${category.id})">
                        Edit
                    </button>
                    <button class="btn-small btn-delete" onclick="categoryManager.deleteCategory(${category.id})">
                        Delete
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });
    }
    
    closeModals() {
        document.getElementById('editModal').style.display = 'none';
        document.getElementById('deleteModal').style.display = 'none';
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
