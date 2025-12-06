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
  <title>Submissions Review</title>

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
  <link rel="stylesheet" href="./admin-submissions-review.css" />

</head>

<body class="dashboard-page">
  <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  <!-- Sidebar -->
  <div id="sidebar-placeholder"></div>
  <main class="main">
    <div class="admin-submissions-review-main-content">
      <h1 class="admin-dashboard-title">Admin Submissions Review</h1>
      <div class="search-bar">
        <select class="search-select">
          <option>Status</option>
          <option>Pending</option>
          <option>Approved</option>
          <option>Rejected</option>
        </select>
        <input type="text" class="search-input" placeholder="Search by name, artwork, or date...">
        <button class="search-button">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
            <line x1="16.65" y1="16.65" x2="21" y2="21" stroke-width="2"></line>
          </svg>
        </button>
      </div>

      <!-- Table -->
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th><input type="checkbox" id="select-all-checkbox" /></th>
              <th>Submitter</th>
              <th>Artwork</th>
              <th>Submission Date</th>
              <th>Role</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- Populated by JS -->
          </tbody>
        </table>
      </div>

      <div class="button-container">
        <button class="btn btn-green btn-accept-all">Accept All</button>
        <button class="btn btn-orange btn-reject-all">Reject All</button>
        <button class="btn btn-red btn-delete-all">Delete All</button>
      </div>
    </div>
  </main>

  <div id="footer-placeholder"></div>


  <!-- JS -->
  <script type="module" src="../../shared/js/loadComponents.js"></script>
  <script type="module" src="./admin-submissions-review.js"></script>

</body>

</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
kara0268's Link 1 and Link 2
Provided efficiency in repetitive tasks
#-# END COMMENT BLOCK #-# -->