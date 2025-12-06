<?php
require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";
require_once "../../inc/csrf.inc.php";

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    header("Location: ../login/login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

$sql = "SELECT
    MIN(ac.id) as id,
    ac.name,
    MAX(ac.description) as description
FROM artwork_categories ac
GROUP BY ac.name
ORDER BY ac.name ASC";

$categories = [];
if ($result = mysqli_query($conn, $sql)) {
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
}
mysqli_close($conn);

// Escape HTML special characters
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Category Tag Management</title>
    <?php csrfMetaTag(); ?>

    <!-- Global CSS -->
    <link rel="stylesheet" href="../../shared/css/variables.css" />
    <link rel="stylesheet" href="../../shared/css/reset.css" />
    <link rel="stylesheet" href="../../shared/css/typography.css" />
    <link rel="stylesheet" href="../../shared/css/utilities.css" />

    <!-- Component CSS -->
    <link rel="stylesheet" href="../../components/navbar/navbar.css" />
    <link rel="stylesheet" href="../../components/sidebar/sidebar.css" />
    <link rel="stylesheet" href="../../components/footer/footer.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="./admin-category-tag-management.css" />

</head>

<body class="dashboard-page">
    <!-- Navbar -->
    <div id="navbar-placeholder"></div>

    <!-- Sidebar -->
    <div id="sidebar-placeholder"></div>


    <!-- Main Content -->
    <main class="main">
        <div class="admin-category-tag-management-main-content">
            <div class="container">
                <h1 class="admin-dashboard-title">Admin Category Tag Management</h1>
            
            <!-- Search Bar and Add Category -->
            <div class="searchbar-wrapper">
                <div class="search-bar">
                    <input type="text" id="searchInput" class="search-input" placeholder="Search categories...">
                </div>

                 <div class="category">
                    <input type="text" id="newCategoryName" class="search-input" placeholder="New Category Name...">
                    <input type="text" id="newCategoryDescription" class="search-input" placeholder="Category Description...">
                    <button id="addCategoryBtn" class="btn btn-primary">+ Add Category</button>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="table-container">
                <table class="table" id="categories-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categoriesTableBody">
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No categories found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr data-category-id="<?= h($cat['id']) ?>">
                                    <td><?= h($cat['name']) ?></td>
                                    <td><?= h($cat['description']) ?></td>
                                    <td>
                                        <button class="btn btn-small btn-primary edit-btn"
                                            data-id="<?= h($cat['id']) ?>"
                                            data-name="<?= h($cat['name']) ?>"
                                            data-description="<?= h($cat['description']) ?>">
                                            Edit
                                        </button>
                                        <button class="btn btn-small btn-danger delete-btn"
                                            data-id="<?= h($cat['id']) ?>"
                                            data-name="<?= h($cat['name']) ?>">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Edit Category</h3>
                    <span class="close">&times;</span>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editCategoryId">
                    <div class="form-group">
                        <label for="editCategoryName">Name:</label>
                        <input type="text" id="editCategoryName" required>
                    </div>
                    <div class="form-group">
                        <label for="editCategoryDescription">Description:</label>
                        <input type="text" id="editCategoryDescription" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="saveEditBtn" class="btn btn-primary">Save Changes</button>
                    <button id="cancelEditBtn" class="btn btn-secondary">Cancel</button>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Confirm Delete</h3>
                    <span class="close">&times;</span>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this category?</p>
                    <p><strong id="deleteCategoryName"></strong></p>
                </div>
                <div class="modal-footer">
                    <button id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
                    <button id="cancelDeleteBtn" class="btn btn-secondary">Cancel</button>
                </div>
            </div>
        </div>

    </main>
    <div id="footer-placeholder"></div>

    <!-- JS -->
    <script type="module" src="../../shared/js/loadComponents.js"></script>
    <script src="admin-category-tag-management.js"></script>
</body>

</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
kara0268's Link 1 and Link 2
Provided efficiency in repetitive tasks
#-# END COMMENT BLOCK #-# -->