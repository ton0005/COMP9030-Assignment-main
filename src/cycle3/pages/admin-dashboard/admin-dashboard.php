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

$totalSubmissions = 0;
$pendingModeration = 0;
$approved = 0;
$rejected = 0;
$totalUsers = 0;
$activeArtists = 0;
$flaggedContent = 0;
$categories = 0;

$sql = "SELECT COUNT(*) as count FROM submissions";
if ($result = mysqli_query($conn, $sql)) {
    if ($row = mysqli_fetch_assoc($result)) {
        $totalSubmissions = $row['count'];
    }
    mysqli_free_result($result);
}

$sql = "SELECT COUNT(*) as count FROM submissions WHERE approval_status = 'Pending'";
if ($result = mysqli_query($conn, $sql)) {
    if ($row = mysqli_fetch_assoc($result)) {
        $pendingModeration = $row['count'];
    }
    mysqli_free_result($result);
}

$sql = "SELECT COUNT(*) as count FROM submissions WHERE approval_status = 'Approved'";
if ($result = mysqli_query($conn, $sql)) {
    if ($row = mysqli_fetch_assoc($result)) {
        $approved = $row['count'];
    }
    mysqli_free_result($result);
}

$sql = "SELECT COUNT(*) as count FROM submissions WHERE approval_status = 'Rejected'";
if ($result = mysqli_query($conn, $sql)) {
    if ($row = mysqli_fetch_assoc($result)) {
        $rejected = $row['count'];
    }
    mysqli_free_result($result);
}

$sql = "SELECT COUNT(*) as count FROM users";
if ($result = mysqli_query($conn, $sql)) {
    if ($row = mysqli_fetch_assoc($result)) {
        $totalUsers = $row['count'];
    }
    mysqli_free_result($result);
}

$sql = "SELECT COUNT(*) as count FROM artists";
if ($result = mysqli_query($conn, $sql)) {
    if ($row = mysqli_fetch_assoc($result)) {
        $activeArtists = $row['count'];
    }
    mysqli_free_result($result);
}

// $sql = "SELECT COUNT(*) as count FROM submissions WHERE is_flagged = 1";
// if ($result = mysqli_query($conn, $sql)) {
//     if ($row = mysqli_fetch_assoc($result)) {
//         $flaggedContent = $row['count'];
//     }
//     mysqli_free_result($result);
// }

$sql = "SELECT COUNT(DISTINCT name) as count FROM artwork_categories";
if ($result = mysqli_query($conn, $sql)) {
    if ($row = mysqli_fetch_assoc($result)) {
        $categories = $row['count'];
    }
    mysqli_free_result($result);
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard Overview</title>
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
  <link rel="stylesheet" href="./admin-dashboard.css" />

</head>

<body class="dashboard-page">
  <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  <!-- Sidebar -->
  <div id="sidebar-placeholder"></div>

  <!-- Main Content -->
  <main class="main admin-dashboard-main-content">
    <h1 class="admin-dashboard-title">Admin Dashboard Overview</h1>

    <p><a href="./reports.php">View Artwork Reports</a></p>

    <section class="admin-dashboard-grid-content" aria-label="Overview metrics">

      <!-- Statistics -->
      <div class="box">
        <h3 class="box-title">Total Submissions</h3>
        <div class="box-value"><?php echo htmlspecialchars($totalSubmissions); ?></div>
      </div>
      <div class="box">
        <h3 class="box-title">Pending Moderation</h3>
        <div class="box-value"><?php echo htmlspecialchars($pendingModeration); ?></div>
      </div>
      <div class="box">
        <h3 class="box-title">Approved</h3>
        <div class="box-value"><?php echo htmlspecialchars($approved); ?></div>
      </div>
      <div class="box">
        <h3 class="box-title">Rejected</h3>
        <div class="box-value"><?php echo htmlspecialchars($rejected); ?></div>
      </div>

      <div class="box">
        <h3 class="box-title">Total Users</h3>
        <div class="box-value"><?php echo htmlspecialchars($totalUsers); ?></div>
      </div>
      <div class="box">
        <h3 class="box-title">Active Artists</h3>
        <div class="box-value"><?php echo htmlspecialchars($activeArtists); ?></div>
      </div>
      <div class="box">
        <h3 class="box-title">Flagged Content</h3>
        <div class="box-value"><?php echo htmlspecialchars($flaggedContent); ?></div>
      </div>
      <div class="box">
        <h3 class="box-title">Categories</h3>
        <div class="box-value"><?php echo htmlspecialchars($categories); ?></div>
      </div>

      <!-- Charts -->
      <div class="box chart chart-inside">
        <h3 class="box-title">Submissions Over Time</h3>
        <div class="chart-lines">
          <svg viewBox="0 0 400 200" aria-label="Line chart placeholder">
            <polyline fill="none" stroke="black" stroke-width="1"
              points="0,150 50,120 100,130 150,90 200,110 250,60 300,80 350,40 400,70" />
          </svg>
        </div>
      </div>

    </section>

  </main>
  <div id="footer-placeholder"></div>

  <!-- JS -->
  <script type="module" src="../../shared/js/loadComponents.js"></script>

</body>

</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
kara0268's Link 4
API endpoint refactored for all CRUD operations
#-# END COMMENT BLOCK #-# -->