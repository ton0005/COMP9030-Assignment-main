<?php
require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    header("Location: ../login/login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin User Management</title>

  <!-- Global CSS -->
  <link rel="stylesheet" href="../../shared/css/variables.css" />
  <link rel="stylesheet" href="../../shared/css/reset.css" />
  <link rel="stylesheet" href="../../shared/css/typography.css" />
  <link rel="stylesheet" href="../../shared/css/utilities.css" />

  <!-- Component CSS -->
  <link rel="stylesheet" href="../../components/navbar/navbar.css" />
  <link rel="stylesheet" href="../../components/footer/footer.css" />
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="./admin-user-management.css" />

</head>

<body class="dashboard-page">
  <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  <!-- Sidebar -->
  <div id="sidebar-placeholder"></div>

  <main class="main">
    <div class="admin-submissions-review-main-content">
      <h1 class="admin-dashboard-title">Admin User Management</h1>

      <div class="searchbar-wrapper">
        <div class="search-bar">
          <select class="search-select">
            <option>Role</option>
            <option>Artist</option>
            <option>General Public</option>
          </select>
          <input type="text" class="search-input" placeholder="Search user...">
          <button class="search-button">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
              <line x1="16.65" y1="16.65" x2="21" y2="21" stroke-width="2"></line>
            </svg>
          </button>
        </div>
        <button class="btn btn-primary button-submissions-review">+ Add user</button>
      </div>

      <!-- Table -->
      <section class="section">
        <div class="table-container">
          <table class="table" id="artworks-table">
            <thead>
              <tr>
                <th><input type="checkbox" /></th>
                <th>Name</th>
                <th>User ID</th>
                <th>Role</th>
                <th>Status</th>
                <th>Last Login</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>
      </section>
    </div>

    <!-- Add User Modal -->
    <div id="addModal" class="modal">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Add New User</h3>
          <span class="close">&times;</span>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="addEmail">Email: <span style="color: red;">*</span></label>
            <input type="email" id="addEmail" required>
          </div>
          <div class="form-group">
            <label for="addFullName">Full Name: <span style="color: red;">*</span></label>
            <input type="text" id="addFullName" required>
          </div>
          <div class="form-group">
            <label for="addPassword">Password: <span style="color: red;">*</span></label>
            <input type="password" id="addPassword" required>
          </div>
          <div class="form-group">
            <label for="addMobile">Mobile:</label>
            <input type="tel" id="addMobile">
          </div>
          <div class="form-group">
            <label for="addAddress">Address:</label>
            <input type="text" id="addAddress">
          </div>
          <div class="form-group">
            <label for="addRole">Role:</label>
            <select id="addRole">
              <option>General Public</option>
              <option>Artist</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button id="saveAddBtn" class="btn btn-primary">Add User</button>
          <button id="cancelAddBtn" class="btn btn-secondary">Cancel</button>
        </div>
      </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editModal" class="modal">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Edit User</h3>
          <span class="close">&times;</span>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editUserId">
          <div class="form-group">
            <label for="editEmail">Email: <span style="color: red;">*</span></label>
            <input type="email" id="editEmail" required>
          </div>
          <div class="form-group">
            <label for="editFullName">Full Name: <span style="color: red;">*</span></label>
            <input type="text" id="editFullName" required>
          </div>
          <div class="form-group">
            <label for="editMobile">Mobile:</label>
            <input type="tel" id="editMobile">
          </div>
          <div class="form-group">
            <label for="editAddress">Address:</label>
            <input type="text" id="editAddress">
          </div>
          <div class="form-group">
            <label for="editRole">Role:</label>
            <select id="editRole">
              <option>General Public</option>
              <option>Artist</option>
            </select>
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
          <p>Are you sure you want to delete this user?</p>
          <p><strong id="deleteUserName"></strong></p>
          <p style="color: #666; font-size: 0.9em;">This action cannot be undone.</p>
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
  <script type="module" src="./admin-user-management.js"></script>

</body>

</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
kara0268's Link 1 and Link 2
Provided efficiency in repetitive tasks
#-# END COMMENT BLOCK #-# -->
