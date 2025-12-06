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
  <title>Admin Sensitive Regions Management</title>

  <!-- Global CSS -->
  <link rel="stylesheet" href="../../shared/css/variables.css" />
  <link rel="stylesheet" href="../../shared/css/reset.css" />
  <link rel="stylesheet" href="../../shared/css/typography.css" />
  <link rel="stylesheet" href="../../shared/css/utilities.css" />

  <!-- Component CSS -->
  <link rel="stylesheet" href="../../components/navbar/navbar.css" />
  <link rel="stylesheet" href="../../components/footer/footer.css" />
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css" />

  <!-- Leaflet Map CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="./admin-sensitive-regions.css" />

</head>

<body class="dashboard-page">
  <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  <!-- Sidebar -->
  <div id="sidebar-placeholder"></div>
  
  <main class="main">
    <div class="admin-submissions-review-main-content">
      <h1 class="admin-dashboard-title">Admin Sensitive Regions Management</h1>

      <!-- Statistics Cards -->
      <section class="admin-dashboard-grid-content" aria-label="Sensitivity metrics">
        <div class="box">
          <h3 class="box-title">Total Regions</h3>
          <div class="box-value">12</div>
        </div>
        <div class="box">
          <h3 class="box-title">Exact Coordinates</h3>
          <div class="box-value">1</div>
        </div>
        <div class="box">
          <h3 class="box-title">General Locality</h3>
          <div class="box-value">2</div>
        </div>
        <div class="box">
          <h3 class="box-title">Region Only</h3>
          <div class="box-value">4</div>
        </div>
        <div class="box">
          <h3 class="box-title">Completely Hidden</h3>
          <div class="box-value">5</div>
        </div>
      </section>

      <!-- Search and Add Region -->
      <div class="add-category">
        <div class="category">
          <input type="text" id="searchRegions" class="search-input" placeholder="Search regions...">
         </div>
      </div>

      <!-- Map View Toggle -->
      <div class="view-toggle">
        <button class="view-btn active" id="table-view-toggle">Table View</button>
        <button class="view-btn" id="map-view-toggle">Map View</button>
      </div>

      <!-- Interactive Map Container -->
      <div id="map-container" class="map-container hidden">
        <div id="sensitivity-map" class="sensitivity-map"></div>
      </div>

      <!-- Table -->
      <section class="section" id="table-section">
        <div class="table-container">
          <table class="table" id="regions-table">
            <thead>
              <tr>
                <th><input type="checkbox" id="select-all" /></th>
                <th>Region Name</th>
                <th>Type</th>
                <th>Geometry</th>
                <th>Sensitivity Level</th>
                <th>Auto-Apply</th>
                <th>Affected Artworks</th>
                <th>Added Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Populated by JavaScript -->
            </tbody>
          </table>
        </div>
      </section>

      <!-- Button Actions -->
      <div class="button-container">
        <button class="btn btn-green button-submissions-review" id="bulk-activate">Activate Selected</button>
        <button class="btn btn-orange button-submissions-review" id="bulk-deactivate">Deactivate Selected</button>
        <button class="btn btn-red button-submissions-review" id="bulk-delete">Delete Selected</button>
      </div>

    </div>
  </main>

  <div id="footer-placeholder"></div>

  <!-- JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
  <script type="module" src="../../shared/js/loadComponents.js"></script>
  <script type="module" src="./admin-sensitive-regions.js"></script>

</body>

</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
kara0268's Link 3
Provided efficiency in repetitive tasks
#-# END COMMENT BLOCK #-# -->