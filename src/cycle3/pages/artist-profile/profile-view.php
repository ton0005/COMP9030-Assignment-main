<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2); // /var/www/html/cycle3
require_once $ROOT . '/inc/dbconn.inc.php';   // $conn (MySQLi)
require_once $ROOT . '/inc/flash.inc.php';

function esc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Logged-in user
$uid = (int)($_SESSION['user_id'] ?? $_SESSION['uid'] ?? 0);
if ($uid <= 0) { header('Location: /cycle3/index.php'); exit; }

// Fetch minimal details used on this page
$u = ['full_name'=>'User Name','email'=>'','bio'=>'','avatar_url'=>null,'mobile'=>'','address'=>''];
if ($st = $conn->prepare("
  SELECT full_name, email, bio, avatar_url, mobile, address
  FROM users WHERE id=?
")) {
  $st->bind_param('i', $uid);
  $st->execute();
  if ($r = $st->get_result()->fetch_assoc()) $u = $r;
  $st->close();
}

if (!function_exists('fetch_latest_submissions')) {
  function fetch_latest_submissions(mysqli $conn, int $artistId, int $limit = 3): array {
    // If your artworks table uses user_id instead of artist_id, switch the WHERE line.
    $sql = "SELECT id, title, created_at
            FROM artworks
            WHERE artist_id = ?
            ORDER BY created_at DESC, id DESC
            LIMIT ?";
    $st = $conn->prepare($sql);
    $st->bind_param('ii', $artistId, $limit);
    $st->execute();
    $res = $st->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $st->close();
    return $rows;
  }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Artist Profile</title>

  <!-- Global CSS -->
  <link rel="stylesheet" href="/cycle3/shared/css/variables.css" />
  <link rel="stylesheet" href="/cycle3/shared/css/reset.css" />
  <link rel="stylesheet" href="/cycle3/shared/css/typography.css" />
  <link rel="stylesheet" href="/cycle3/shared/css/utilities.css" />

  <!-- Components -->
  <link rel="stylesheet" href="/cycle3/components/navbar/navbar.css" />
  <link rel="stylesheet" href="/cycle3/components/sidebar/sidebar.css" />
  <link rel="stylesheet" href="/cycle3/components/card/card.css" />
  <link rel="stylesheet" href="/cycle3/components/pagination/pagination.css" />
  <link rel="stylesheet" href="/cycle3/components/footer/footer.css" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="/cycle3/pages/artist-profile/profile-view.css" />
</head>
<body class="dashboard-page">
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>

  <main class="main" aria-labelledby="page-title">
    <h1 id="page-title" class="sr-only">My Profile</h1>
    <div class="flash" aria-live="polite"><?php displayFlashMessages(); ?></div>

    <!-- Summary -->
    <section class="summary summary--wide card">
      <img
        src="<?php echo $u['avatar_url'] ? esc($u['avatar_url']) : '/cycle3/assets/img/avatar-placeholder.webp'; ?>"
        alt="Avatar"
        class="profile-picture" />
      <div class="summary__body">
        <h2 id="viewName"><?php echo esc($u['full_name'] ?: 'User Name'); ?></h2>
        <p id="viewBio" class="muted">
          <?php echo nl2br(esc($u['bio'] ?: 'Contemporary Indigenous artist exploring cultural themes and stories')); ?>
        </p>
        <p><strong>Email:</strong> <span><?php echo esc($u['email'] ?: 'Not provided'); ?></span></p>
        <p><strong>Mobile:</strong> <span><?php echo esc($u['mobile'] ?: 'Not provided'); ?></span></p>
        <p><strong>Address:</strong> <span><?php echo esc($u['address'] ?: 'Not provided'); ?></span></p>

        <a id="btnEdit" class="btn btn-primary card__btn" href="/cycle3/pages/artist-profile/profile-edit.php">Edit Profile</a>
      </div>
    </section>



          <!-- My Submissions -->
          <section aria-labelledby="my-submissions-title">
            <h2 id="my-submissions-title" class="section-title">My Submissions</h2>

            <?php
              $artistId = (int)($_SESSION['artist_id'] ?? $uid);
              $subs = $artistId > 0 ? fetch_latest_submissions($conn, $artistId, 3) : [];
              $shown = 0;
              // use the same kind of placeholder your old HTML used
              // $placeholder = "https://placehold.co/284x129"; // or /cycle3/assets/img/placeholder-284x129.png

              $placeholder = "/cycle3/pages/browse-art-list/img/img.jpg";
            ?>

            <div class="cards-grid" role="list">
              <?php foreach ($subs as $s): ?>
                <article class="card card--submitted" role="listitem">
                  <img src="<?= $placeholder ?>" alt="Artwork preview" class="card__media" />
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
                <?php $shown++; ?>
              <?php endforeach; ?>

              <?php for (; $shown < 3; $shown++): ?>
                <!-- pad to always show 3 cards, matching Cycle 2 static look -->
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
            </div>
          </section>


  <div id="footer-placeholder"></div>

  <!-- Scripts -->
  <script type="module" src="/cycle3/shared/js/loadComponents.js"></script>
  <script src="/cycle3/pages/artist-profile/profile-view.js" defer></script>
</body>
</html>


<!-- #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1 and Link 2
Provided efficiency in repetitive tasks and formatting assistance.
#-# END COMMENT BLOCK #-# -->