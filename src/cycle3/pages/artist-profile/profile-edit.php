<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2); // /var/www/html/cycle3
require_once $ROOT . '/inc/dbconn.inc.php';
require_once $ROOT . '/inc/csrf.inc.php';
require_once $ROOT . '/inc/flash.inc.php';

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Require login (uses either session key)
$uid = (int)($_SESSION['user_id'] ?? $_SESSION['uid'] ?? 0);
if ($uid <= 0) { header('Location: /cycle3/index.php'); exit; }

// Prefill from users
$u = ['full_name'=>'','email'=>'','bio'=>'','avatar_url'=>'','mobile'=>'','address'=>''];
if ($st = $conn->prepare("
  SELECT full_name, email, bio, avatar_url, mobile, address
  FROM users WHERE id=?
")) {
  $st->bind_param('i', $uid);
  $st->execute();
  if ($r = $st->get_result()->fetch_assoc()) $u = $r;
  $st->close();
}

// Latest 3 artworks for this artist (no UI changes)
function fetch_latest_submissions(mysqli $conn, int $artistId, int $limit = 3): array {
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

$csrf = generateCSRFToken();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Artist Edit Profile</title>

  <!-- Global CSS (absolute paths so they always resolve) -->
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

  <!-- Page CSS (your file) -->
  <link rel="stylesheet" href="/cycle3/pages/artist-profile/profile-edit.css" />
</head>
<body class="dashboard-page">
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>

  <main class="main profile-edit" aria-labelledby="page-title">
    <h1 id="page-title" class="sr-only">Edit Profile</h1>

    <div class="flash" aria-live="polite"><?php displayFlashMessages(); ?></div>

 

    <form id="profileForm"
      method="POST"
      action="/cycle3/pages/artist-profile/profile_edit_process.inc.php"
      enctype="multipart/form-data"
      novalidate>
  <input type="hidden" name="csrf_token" value="<?php echo esc($csrf); ?>">
  <input type="hidden" name="remove_avatar" id="removeAvatarFlag" value="0">


      <div class="form-grid">
        <!-- Avatar uploader -->
        <section class="avatar-section">
          <label class="label">Profile Picture</label>
          <div class="uploader" aria-label="Profile picture uploader">
            <div class="dropzone" id="dropzone" tabindex="0">
              <input id="avatarInput" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" hidden>
              <?php if (!empty($u['avatar_url'])): ?>
                <img id="avatarPreview" alt="Profile picture preview" src="<?php echo esc($u['avatar_url']); ?>">
                <div class="placeholder" id="avatarPlaceholder" hidden>
                  <p>Drag &amp; drop</p>
                  <button type="button" class="btn" id="btnBrowse">Browse</button>
                </div>
              <?php else: ?>
                <img id="avatarPreview" alt="Profile picture preview" hidden>
                <div class="placeholder" id="avatarPlaceholder">
                  <p>Drag &amp; drop</p>
                  <button type="button" class="btn" id="btnBrowse" type="button">Browse</button>
                </div>
              <?php endif; ?>
            </div>
            <button type="button" class="btn" id="btnRemove">Remove</button>
          </div>
        </section>

        <!-- Fields -->
        <section class="fields">
          <label class="label" for="name">Full Name</label>
          <input id="name" name="full_name" autocomplete="name" required maxlength="120"
                 value="<?php echo esc($u['full_name']); ?>">
          <small class="error" id="errName"></small>

          <label class="label" for="bio">Bio</label>
          <textarea id="bio" name="bio" rows="4" maxlength="240" placeholder="Provide a bio"><?php echo esc($u['bio']); ?></textarea>
          <small class="muted" id="bioCount">0 / 240</small>

          <label class="label" for="email">Email</label>
          <input id="email" name="email" type="email" autocomplete="email" value="<?php echo esc($u['email']); ?>" readonly>
          <small class="error" id="errEmail"></small>

          <label class="label" for="address">Address</label>
          <input id="address" name="address" autocomplete="street-address" value="<?php echo esc($u['address'] ?? ''); ?>">

          <label class="label" for="phone">Mobile</label>
          <input id="phone" name="mobile" inputmode="tel" autocomplete="tel" maxlength="20" value="<?php echo esc($u['mobile'] ?? ''); ?>">
          
        </section>
      </div>

      <div class="actions">
        <a class="btn" href="/cycle3/pages/artist-profile/profile-view.php">Cancel</a>
        <button type="submit" class="btn btn-primary" id="btnSave">Save</button>
      </div>
    </form>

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
  <script src="/cycle3/pages/artist-profile/profile-edit.js" defer></script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1 and Link 2
Provided efficiency in repetitive tasks and formatting assistance.
#-# END COMMENT BLOCK #-# -->