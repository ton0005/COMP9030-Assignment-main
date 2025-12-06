<?php
require_once "./inc/dbconn.inc.php";
require_once "./inc/session.inc.php";

// Fetch distinct artwork types
$artworkTypes = [];
$typeQuery = $conn->query("SELECT DISTINCT type FROM artworks WHERE type IS NOT NULL AND type <> '' ORDER BY type ASC");
if ($typeQuery) {
    while ($row = $typeQuery->fetch_assoc()) {
        $artworkTypes[] = $row['type'];
    }
}

// Fetch all artworks with coordinates and artist full name
$artworks = [];
// Fetch all approved artworks with coordinates and artist full name
$artworks = [];
$artQuery = $conn->query("
  SELECT 
    a.id,
    a.title,
    a.type,
    a.description,
    a.latitude,
    a.longitude,
    a.sensitivity_level,
    u.full_name AS artist_name,
    (
      SELECT ai.url
      FROM artwork_images AS ai
      WHERE ai.artwork_id = a.id
      ORDER BY ai.sort_order ASC, ai.id ASC
      LIMIT 1
    ) AS image_url
  FROM artworks AS a
  INNER JOIN submissions AS s ON a.id = s.artwork_id AND s.approval_status = 'Approved'
  LEFT JOIN artists AS ar ON a.artist_id = ar.id
  LEFT JOIN users AS u ON ar.id = u.id
  WHERE a.latitude IS NOT NULL AND a.longitude IS NOT NULL
  ORDER BY a.created_at DESC
");


function normalizeImagePath($url) {
    if (!$url) return null;

    // Remove leading `/src/cycle3` (since that isn't public)
    $cleaned = str_replace(['/src', 'src'], '', $url);

    // Ensure it starts with `/`
    if ($cleaned[0] !== '/') {
        $cleaned = '/' . $cleaned;
    }

    // Prepend base path if needed
    return $cleaned;
}

if ($artQuery) {
    while ($row = $artQuery->fetch_assoc()) {
        $artworks[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'type' => $row['type'] ?? 'Other',
            'coords' => [
                'lat' => isset($row['latitude']) ? floatval($row['latitude']) : null,
                'lng' => isset($row['longitude']) ? floatval($row['longitude']) : null
            ],
            'description' => $row['description'],
            'artist' => $row['artist_name'] ?? null,
            'sensitivity' => $row['sensitivity_level'] ?? 'level-1',
            // ✅ normalize image URL so it becomes web-accessible
            'image' => normalizeImagePath($row['image_url'] ?? null)
        ];
    }
}

$userSession = null;
if (isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true) {
    $userSession = [
        'email' => $_SESSION['email'],
        'role' => $_SESSION['role']
    ];
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Submissions Review</title>

    <!-- Global CSS -->
    <link rel="stylesheet" href="./shared/css/variables.css" />
    <link rel="stylesheet" href="./shared/css/reset.css" />
    <link rel="stylesheet" href="./shared/css/typography.css" />
    <link rel="stylesheet" href="./shared/css/utilities.css" />

    <!-- Component CSS -->
    <link rel="stylesheet" href="./components/navbar/navbar.css" />
    <link rel="stylesheet" href="./components/footer/footer.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="./pages/home/home.css" />

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>


<body>
    <!-- Navigation Header -->
    <div id="navbar-placeholder"></div>

    <main class="main">
      <section id="hero" class="section active">
        <div class="hero hero-bg">
          <div class="hero-content">
            <h1>Welcome to the Indigenous Art Atlas</h1>
            <p>
              Discover indigenous art from around the world with respect and cultural sensitivity. Our
              platform provides approved art entries and has traditional and cultural knowledge.
            </p>

            <!-- Search with autocomplete -->
            <div class="search-wrapper">
              <div class="search-input-box">
                <input 
                  type="text" 
                  id="search-input" 
                  placeholder="Search artist, artwork, or place..."
                  autocomplete="off" 
                />
                <button class="icon-button" aria-label="Search" type="button">
                  <svg 
                    class="icon icon-search" 
                    xmlns="http://www.w3.org/2000/svg" 
                    fill="none" 
                    viewBox="0 0 24 24" 
                    stroke="currentColor"
                  >
                    <circle cx="11" cy="11" r="8" stroke-width="2" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2" />
                  </svg>
                </button>
              </div>
              <ul id="autocomplete-list"></ul>
            </div>

            <!-- Browse Arts Button -->
            <div style="margin-top: 24px;">
              <a href="./pages/browse-art-list/browse-art-list.php" id="browse-arts-btn" class="btn btn-hero btn-large">
                Browse Arts
              </a>
            </div>
            </div>

          </div>
        </div>
      </section>

      <!-- Interactive Map -->
      <section id="intractive-map" class="section active">
          <!-- Map -->
          <div class="map-section">
              <h2>Art Location Map</h2>
              <div class="map-wrapper">
          <div class="map-controls">
            <div id="map-layer-control"></div>
            <div id="map-legend"></div>
          </div>
          <div id="map"></div>
        </div>	
          </div>
      </section>

      <!-- Featured Arts -->
      <section id="featured-art" class="section active">
            <div class="featured-section">
                <h2>Recently Added and Featured Art</h2>
                <div class="art-grid" id="featuredArt">
                    <!-- Populated by JS -->
                </div>
            </div>
      </section>
    </main>
    
    <!-- Footer -->
    <div id="footer-placeholder"></div>

    <script>
        <?php if ($userSession): ?>
        localStorage.setItem('loggedInUser', JSON.stringify(<?php echo json_encode($userSession); ?>));
        <?php else: ?>
        localStorage.removeItem('loggedInUser');
        <?php endif; ?>
    </script>

    <!-- Leaflet.js JavaScript -->
    <script type="module" src="./shared/js/loadComponents.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
      const ARTWORKS_DATA = <?= json_encode($artworks, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
      const ARTWORK_TYPES = <?= json_encode($artworkTypes, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="./pages/home/home.js"></script>

<?php
$conn->close();
?>
  </body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 2
Gave structure and guide to build upon, and helps translate ideas into code
#-# END COMMENT BLOCK #-# -->