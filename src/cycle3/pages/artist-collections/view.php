<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();

/* ---------- Env-aware includes (match artist-collections.php) ---------- */
if (getenv('CODESPACES') === 'true' || getenv('MYSQL_HOST')) {
  // Codespaces / remote
  require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/dbconn.inc.php");
  require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/session.inc.php");
  require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/csrf.inc.php");
  require_once($_SERVER['DOCUMENT_ROOT'] . "/cycle3/inc/flash.inc.php");
} else {
  // Localhost
  $APP_ROOT = dirname(__DIR__, 2); // /var/www/html/cycle3
  require_once $APP_ROOT . '/inc/dbconn.inc.php';
  require_once $APP_ROOT . '/inc/session.inc.php';
  require_once $APP_ROOT . '/inc/csrf.inc.php';
  require_once $APP_ROOT . '/inc/flash.inc.php';
}

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function getThumbUrl(?string $dbPath): string {
    if (!$dbPath) return '/cycle3/shared/img/placeholder.png'; // fallback

    // Remove leading 'src/' if present
    $path = preg_replace('#^src/#', '', $dbPath);

    // Ensure absolute path from web root
    return '/' . $path;
}


/* ---------- Auth ---------- */
$uid = (int)($_SESSION['user_id'] ?? $_SESSION['uid'] ?? 0);
if ($uid <= 0) { header('Location: /cycle3/index.php'); exit; }

/* ============================================================
   POST HANDLER (same page)
   ============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action        = $_POST['action']        ?? '';
  $collection_id = (int)($_POST['collection_id'] ?? 0);
  $csrf          = $_POST['csrf'] ?? '';

  if (!validateCSRFToken($csrf)) { header('HTTP/1.1 403 Forbidden'); exit('Invalid CSRF token'); }
  if ($collection_id <= 0)       { header('HTTP/1.1 400 Bad Request'); exit('Invalid collection'); }

  // Ownership guard
  $stmt = $conn->prepare('SELECT owner_id FROM collections WHERE id=? LIMIT 1');
  $stmt->bind_param('i', $collection_id);
  $stmt->execute();
  $owner = $stmt->get_result()->fetch_column();
  $stmt->close();
  if ((int)$owner !== $uid) { header('HTTP/1.1 403 Forbidden'); exit('Not allowed'); }

  if ($action === 'add_item') {
    $artwork_id = (int)($_POST['artwork_id'] ?? 0);
    if ($artwork_id > 0) {
      $stmt = $conn->prepare('SELECT 1 FROM collection_items WHERE collection_id=? AND artwork_id=? LIMIT 1');
      $stmt->bind_param('ii', $collection_id, $artwork_id);
      $stmt->execute();
      $exists = $stmt->get_result()->fetch_column();
      $stmt->close();

      if (!$exists) {
        $stmt = $conn->prepare('SELECT COALESCE(MAX(position), 0) + 1 FROM collection_items WHERE collection_id=?');
        $stmt->bind_param('i', $collection_id);
        $stmt->execute();
        $pos = (int)$stmt->get_result()->fetch_column();
        $stmt->close();

        $stmt = $conn->prepare('INSERT INTO collection_items (collection_id, artwork_id, position, added_at) VALUES (?,?,?,NOW())');
        $stmt->bind_param('iii', $collection_id, $artwork_id, $pos);
        $stmt->execute();
        $stmt->close();
      }
    }
  } elseif ($action === 'remove_item') {
    $artwork_id = (int)($_POST['artwork_id'] ?? 0);
    if ($artwork_id > 0) {
      $stmt = $conn->prepare('DELETE FROM collection_items WHERE collection_id=? AND artwork_id=? LIMIT 1');
      $stmt->bind_param('ii', $collection_id, $artwork_id);
      $stmt->execute();
      $stmt->close();
    }
  } elseif ($action === 'move_item') {
    $artwork_id = (int)($_POST['artwork_id'] ?? 0);
    $dir        = $_POST['dir'] ?? '';
    if ($artwork_id > 0 && in_array($dir, ['up','down'], true)) {
      $stmt = $conn->prepare('SELECT position FROM collection_items WHERE collection_id=? AND artwork_id=?');
      $stmt->bind_param('ii', $collection_id, $artwork_id);
      $stmt->execute();
      $pos = $stmt->get_result()->fetch_column();
      $stmt->close();

      if ($pos !== null) {
        $pos = (int)$pos;
        if ($dir === 'up') {
          $stmt = $conn->prepare('SELECT artwork_id, position FROM collection_items WHERE collection_id=? AND position < ? ORDER BY position DESC LIMIT 1');
        } else {
          $stmt = $conn->prepare('SELECT artwork_id, position FROM collection_items WHERE collection_id=? AND position > ? ORDER BY position ASC LIMIT 1');
        }
        $stmt->bind_param('ii', $collection_id, $pos);
        $stmt->execute();
        $nbr = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($nbr) {
          $conn->begin_transaction();
          try {
            $stmt = $conn->prepare('UPDATE collection_items SET position=? WHERE collection_id=? AND artwork_id=?');
            $stmt->bind_param('iii', $nbr['position'], $collection_id, $artwork_id);
            $stmt->execute();
            $stmt->bind_param('iii', $pos, $collection_id, $nbr['artwork_id']);
            $stmt->execute();
            $stmt->close();
            $conn->commit();
          } catch (\Throwable $e) {
            $conn->rollback();
          }
        }
      }
    }
  }

  

  header('Location: '.$_SERVER['PHP_SELF'].'?id='.$collection_id.'&show=items');
  exit;
}

/* ============================================================
   GET RENDER
   ============================================================ */
$collectionId = (int)($_GET['id'] ?? 0);
if ($collectionId <= 0) { http_response_code(404); echo "Collection not found"; exit; }

$stmt = $conn->prepare('SELECT id, owner_id, title, description, created_at FROM collections WHERE id=? LIMIT 1');
$stmt->bind_param('i', $collectionId);
$stmt->execute();
$col = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$col || (int)$col['owner_id'] !== $uid) { http_response_code(403); echo "Not allowed"; exit; }

$csrf = esc(generateCSRFToken());

/* ---------- Existing items ---------- */
$sqlItems = "
  SELECT
    ci.artwork_id, ci.position, ci.added_at,
    a.title AS artwork_title,
    ai.url  AS thumbnail_url
  FROM collection_items ci
  JOIN artworks a ON a.id = ci.artwork_id
  LEFT JOIN artwork_images ai
         ON ai.artwork_id = ci.artwork_id AND ai.sort_order = 0
  WHERE ci.collection_id = ?
  ORDER BY ci.position ASC, ci.added_at ASC
";
$stmt = $conn->prepare($sqlItems);
$stmt->bind_param('i', $collectionId);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

/* ---------- Artworks (search + pagination) ---------- */
$kw        = trim($_GET['q'] ?? '');
$page      = max(1, (int)($_GET['p'] ?? 1));
$pp        = 18;
$off       = ($page - 1) * $pp;
$showPanel = ($_GET['show'] ?? '') === 'add';

$where = []; $params = []; $types = '';
if ($kw !== '') { $where[] = 'a.title LIKE CONCAT("%", ?, "%")'; $params[] = $kw; $types .= 's'; }
$W = $where ? ('WHERE '.implode(' AND ', $where)) : '';

$stmt = $conn->prepare("SELECT COUNT(*) FROM artworks a $W");
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = (int)$stmt->get_result()->fetch_column();
$stmt->close();

$pages = max(1, (int)ceil($total / $pp));

$sqlList = "
  SELECT a.id, a.title, a.type, a.artist_id, ai.url AS thumb
  FROM artworks a
  LEFT JOIN artwork_images ai
    ON ai.artwork_id = a.id AND ai.sort_order = 0
  $W
  ORDER BY a.id DESC
  LIMIT ? OFFSET ?
";
$stmt = $conn->prepare($sqlList);
$bindTypes  = $types.'ii';
$bindParams = $params; $bindParams[] = $pp; $bindParams[] = $off;
if ($types) $stmt->bind_param($bindTypes, ...$bindParams);
else        $stmt->bind_param('ii', $pp, $off);
$stmt->execute();
$artworks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?= esc($col['title']) ?> – Collection</title>

  <!-- same asset stack as artist-collections.php -->
  <link rel="stylesheet" href="../../shared/css/reset.css">
  <link rel="stylesheet" href="../../shared/css/variables.css">
  <link rel="stylesheet" href="../../shared/css/typography.css">
  <link rel="stylesheet" href="../../shared/css/utilities.css">
  <link rel="stylesheet" href="../../components/navbar/navbar.css">
  <link rel="stylesheet" href="../../components/footer/footer.css">
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css">
  <link rel="stylesheet" href="./artist-collections.css">

  <style>
    /* minor helpers for this page */
    :root { --gap:16px; }
    .grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap:var(--gap); }
    .item { border:1px solid #e5e7eb; border-radius:10px; padding:12px; background:#fff; }
    .thumb { height:120px; border-radius:8px; overflow:hidden; background:linear-gradient(120deg,#f2f3f5,#e9eef8); }
    .thumb img { width:100%; height:100%; object-fit:cover; display:block; }
    .actions { display:flex; gap:8px; margin-top:6px; }
    .btn-small { padding:6px 8px; font-size:.9rem; }
    nav.pager .btn { padding:6px 10px; }
    #addPanel[hidden] { display:none; }
    .headerRow { display:flex; justify-content:space-between; align-items:center; }
  </style>

  <script>
    function toggleAddPanel() {
      const p = document.getElementById('addPanel');
      const btn = document.getElementById('toggleAddBtn');
      const isHidden = p.hasAttribute('hidden');
      if (isHidden) { p.removeAttribute('hidden'); btn.setAttribute('aria-expanded','true'); history.replaceState(null,'', '?id=<?= (int)$collectionId ?>&show=add'); }
      else          { p.setAttribute('hidden','');   btn.setAttribute('aria-expanded','false'); history.replaceState(null,'', '?id=<?= (int)$collectionId ?>'); }
    }
  </script>
</head>
<body class="dashboard-page">
  <!-- same header + sidebar placeholders -->
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>

  <main class="main collections" aria-labelledby="page-title">
    <a class="btn btn-ghost" href="/cycle3/pages/artist-collections/artist-collections.php">← Back to My Collections</a>

    <div class="headerRow">
      <div>
        <h1 id="page-title"><?= esc($col['title']) ?></h1>
        <?php if (!empty($col['description'])): ?>
          <p class="muted"><?= nl2br(esc($col['description'])) ?></p>
        <?php endif; ?>
      </div>
      <button id="toggleAddBtn" class="btn btn-primary" onclick="toggleAddPanel()" aria-controls="addPanel" aria-expanded="<?= $showPanel ? 'true' : 'false' ?>">
        Add artwork
      </button>
    </div>

    <!-- Items at the top -->
    <section class="card">
      <h2>Items</h2>
      <div class="grid">
        <?php foreach ($items as $it): ?>
          <div class="item">
            <div class="thumb">
              <?php if (!empty($it['thumbnail_url'])): ?>
                <img src="<?= esc(getThumbUrl($it['thumbnail_url'])) ?>" alt="">
              <?php else: ?>
                <div class="thumb--ph"></div>
              <?php endif; ?>
            </div>
            <h3><?= esc($it['artwork_title'] ?? ('Artwork #'.$it['artwork_id'])) ?></h3>
            <div class="muted">Position: <?= (int)$it['position'] ?></div>

            <div class="actions">
              <form class="inline" method="post" action="">
                <input type="hidden" name="action" value="remove_item">
                <input type="hidden" name="collection_id" value="<?= (int)$collectionId ?>">
                <input type="hidden" name="artwork_id" value="<?= (int)$it['artwork_id'] ?>">
                <input type="hidden" name="csrf" value="<?= $csrf ?>">
                <button class="btn btn-danger btn-small" type="submit" onclick="return confirm('Remove this item?')">Remove</button>
              </form>
              <form class="inline" method="post" action="">
                <input type="hidden" name="action" value="move_item">
                <input type="hidden" name="collection_id" value="<?= (int)$collectionId ?>">
                <input type="hidden" name="artwork_id" value="<?= (int)$it['artwork_id'] ?>">
                <input type="hidden" name="dir" value="up">
                <input type="hidden" name="csrf" value="<?= $csrf ?>">
                <button class="btn btn-small" type="submit">▲</button>
              </form>
              <form class="inline" method="post" action="">
                <input type="hidden" name="action" value="move_item">
                <input type="hidden" name="collection_id" value="<?= (int)$collectionId ?>">
                <input type="hidden" name="artwork_id" value="<?= (int)$it['artwork_id'] ?>">
                <input type="hidden" name="dir" value="down">
                <input type="hidden" name="csrf" value="<?= $csrf ?>">
                <button class="btn btn-small" type="submit">▼</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (empty($items)): ?>
        <p class="muted">No items yet. Click <em>Add artwork</em> to start filling this collection.</p>
      <?php endif; ?>
    </section>

    <!-- Add artworks panel (bottom, toggleable) -->
    <section class="card" id="addPanel" <?= $showPanel ? '' : 'hidden' ?>>
      <h2>Add artworks to this collection</h2>

      <form method="get" action="" style="display:flex; gap:8px; align-items:center; margin-bottom:8px;">
        <input type="hidden" name="id" value="<?= (int)$collectionId ?>">
        <input type="search" name="q" value="<?= esc($kw) ?>" placeholder="Search artworks…">
        <button class="btn" type="submit">Filter</button>
      </form>

      <div class="grid">
        <?php foreach ($artworks as $a): ?>
          <div class="item">
            <div class="thumb">
              <?php if (!empty($a['thumb'])): ?>
                <img src="<?= esc(getThumbUrl($a['thumb'])) ?>" alt="">
              <?php else: ?>
                <div class="thumb--ph"></div>
              <?php endif; ?>
            </div>
            <h3 style="margin:.4rem 0; font-size:1rem;"><?= esc($a['title']) ?></h3>
            <div class="muted">#<?= (int)$a['id'] ?> · <?= esc($a['type']) ?></div>

            <form class="inline" method="post" action="">
              <input type="hidden" name="action" value="add_item">
              <input type="hidden" name="collection_id" value="<?= (int)$collectionId ?>">
              <input type="hidden" name="artwork_id" value="<?= (int)$a['id'] ?>">
              <input type="hidden" name="csrf" value="<?= $csrf ?>">
              <button class="btn btn-primary btn-small" type="submit">Add</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if ($pages > 1): ?>
        <nav class="pager" style="margin-top:10px; display:flex; gap:6px; flex-wrap:wrap;">
          <?php for ($i=1; $i<=$pages; $i++): ?>
            <a class="btn <?= $i===$page?'btn-primary':'' ?>"
               href="?id=<?= (int)$collectionId ?>&q=<?= urlencode($kw) ?>&p=<?= $i ?>&show=add"><?= $i ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    </section>
  </main>

  <!-- load shared components (navbar, sidebar, footer) -->
  <script type="module" src="../../shared/js/loadComponents.js"></script>
</body>
</html>


<!-- #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 2
Provided efficiency in repetitive tasks and formatting assistance.
#-# END COMMENT BLOCK #-# -->