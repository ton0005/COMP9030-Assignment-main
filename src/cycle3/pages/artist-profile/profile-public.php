<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2);
require_once $ROOT . '/inc/dbconn.inc.php';
require_once $ROOT . '/inc/flash.inc.php';

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Normalize DB path → web path
function normalize_artwork_image(string $path): string {
    if (!$path) return '/cycle3/pages/browse-art-list/img/img.jpg'; // placeholder
    // Remove leading "src/" if present
    $path = preg_replace('#^src/#', '', $path);
    // Ensure it starts with slash
    return '/' . ltrim($path, '/');
}

// 1) Read artist ID from URL
$artistId = (int)($_GET['id'] ?? 0);
if ($artistId <= 0) {
  http_response_code(404);
  echo "Artist not found.";
  exit;
}

// 2) Fetch public profile data
$u = [
  'full_name'  => 'Unknown Artist',
  'bio'        => '',
  'avatar_url' => null,
  'email'      => '',
  'mobile'     => '',
  'address'    => '',
];
if ($st = $conn->prepare("
  SELECT full_name, bio, avatar_url, email, mobile, address
  FROM users
  WHERE id = ?
  LIMIT 1
")) {
  $st->bind_param('i', $artistId);
  $st->execute();
  if ($r = $st->get_result()->fetch_assoc()) $u = $r;
  $st->close();
}

// 3) Decide whether to show private fields (owner or admin)
$viewerId    = (int)($_SESSION['user_id'] ?? 0);
$viewerRole  = (string)($_SESSION['role'] ?? '');
$showPrivate = ($viewerId === $artistId) || ($viewerRole === 'admin');

// 4) Fetch latest 3 submissions
if (!function_exists('fetch_latest_submissions')) {
  function fetch_latest_submissions(mysqli $conn, int $artistId, int $limit = 3): array {
    $sql = "
      SELECT 
        a.id,
        a.title,
        COALESCE(s.date_submitted, a.created_at) AS created_at,
        (
          SELECT ai.url 
          FROM artwork_images ai 
          WHERE ai.artwork_id = a.id
          ORDER BY ai.sort_order ASC, ai.id ASC
          LIMIT 1
        ) AS image_url
      FROM artworks a
      JOIN submissions s ON s.artwork_id = a.id
      WHERE a.artist_id = ?
        AND s.approval_status = 'Approved'
      ORDER BY COALESCE(s.date_submitted, a.created_at) DESC, a.id DESC
      LIMIT ?
    ";
    $st = $conn->prepare($sql);
    $st->bind_param('ii', $artistId, $limit);
    $st->execute();
    $res  = $st->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $st->close();

    // Normalize image URLs
    foreach ($rows as &$row) {
      $row['image_url'] = normalize_artwork_image($row['image_url'] ?? '');
    }
    unset($row);
    return $rows;
  }
}

$subs = fetch_latest_submissions($conn, $artistId, 3);
$placeholder = '/cycle3/pages/browse-art-list/img/img.jpg';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($u['full_name']) ?> • Profile</title>

  <!-- Global CSS -->
  <link rel="stylesheet" href="/cycle3/shared/css/variables.css" />
  <link rel="stylesheet" href="/cycle3/shared/css/reset.css" />
  <link rel="stylesheet" href="/cycle3/shared/css/typography.css" />
  <link rel="stylesheet" href="/cycle3/shared/css/utilities.css" />

  <!-- Components -->
  <link rel="stylesheet" href="/cycle3/components/navbar/navbar.css" />
  <link rel="stylesheet" href="/cycle3/components/card/card.css" />
  <link rel="stylesheet" href="/cycle3/components/footer/footer.css" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="/cycle3/pages/artist-profile/profile-view.css" />
</head>
<body>
  <div id="navbar-placeholder"></div>

  <main class="main" aria-labelledby="page-title" style="max-width:1100px;margin:0 auto;">
    <h1 id="page-title" class="sr-only"><?= esc($u['full_name']) ?> — Profile</h1>

    <!-- Summary -->
    <section class="summary summary--wide card">
      <img
        src="<?= $u['avatar_url'] ? esc($u['avatar_url']) : '/cycle3/shared/assets/avater.png'; ?>"
        alt="Avatar"
        class="profile-picture" />
      <div class="summary__body">
        <h2><?= esc($u['full_name']) ?></h2>
        <p class="muted"><?= nl2br(esc($u['bio'] ?: '')) ?></p>

        <!-- Public fields; private info shown only to owner/admin -->
        <p><strong>Email:</strong> 
          <span><?= $showPrivate ? esc($u['email'] ?: 'Not provided') : 'Hidden' ?></span>
        </p>
        <p><strong>Mobile:</strong> 
          <span><?= $showPrivate ? esc($u['mobile'] ?: 'Not provided') : 'Hidden' ?></span>
        </p>
        <p><strong>Address:</strong> 
          <span><?= $showPrivate ? esc($u['address'] ?: 'Not provided') : 'Hidden' ?></span>
        </p>
      </div>
    </section>

    <!-- Latest submissions -->
    <section aria-labelledby="artist-submissions-title">
      <h2 id="artist-submissions-title" class="section-title">Latest Submissions</h2>

      <div class="cards-grid" role="list">
        <?php if ($subs): ?>
          <?php foreach ($subs as $s): ?>
            <article class="card card--submitted" role="listitem">
              <img src="<?= $s['image_url'] ?>" alt="Artwork preview" class="card__media" />
              <div class="card__row">
                <div class="card__text">
                  <h3 class="card__title"><?= esc($s['title']) ?></h3>
                  <p class="card__meta">
                    Date of Submission:
                    <?= !empty($s['created_at']) ? esc(date('d M Y', strtotime($s['created_at']))) : '' ?>
                  </p>
                </div>
                <span class="badge badge--gray">Submitted</span>
              </div>
            </article>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Keep the look consistent with three placeholders -->
          <?php for ($i=0; $i<3; $i++): ?>
            <article class="card card--submitted" role="listitem">
              <img src="<?= $placeholder ?>" alt="Artwork preview" class="card__media" />
              <div class="card__row">
                <div class="card__text">
                  <h3 class="card__title">Artwork Title</h3>
                  <p class="card__meta">Date of Submission</p>
                </div>
                <span class="badge badge--gray">Submitted</span>
              </div>
            </article>
          <?php endfor; ?>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <div id="footer-placeholder"></div>

  <script type="module" src="/cycle3/shared/js/loadComponents.js"></script>
</body>
</html>


<!-- #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1 and Link 2
Provided efficiency in repetitive tasks and formatting assistance.
#-# END COMMENT BLOCK #-# -->