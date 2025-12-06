<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2);
require_once $ROOT . '/inc/dbconn.inc.php';
require_once $ROOT . '/inc/csrf.inc.php';

if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Admins only'); }

$artworkId = (int)($_GET['artwork_id'] ?? 0);
$fallbackUsed = false;

if ($artworkId <= 0) {
  // Try to auto-pick the most recent artwork that has any versions
  $q = $conn->query("SELECT artwork_id FROM artwork_versions ORDER BY created_at DESC LIMIT 1");
  if ($row = $q->fetch_assoc()) {
    $artworkId = (int)$row['artwork_id'];
    $fallbackUsed = true;
  }
}
?>


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Version History</title>

  <!-- Global CSS -->
  <link rel="stylesheet" href="../../shared/css/variables.css" />
  <link rel="stylesheet" href="../../shared/css/reset.css" />
  <link rel="stylesheet" href="../../shared/css/typography.css" />
  <link rel="stylesheet" href="../../shared/css/utilities.css" />

  <!-- Component CSS (needed for navbar/sidebar/footer) -->
  <link rel="stylesheet" href="../../components/navbar/navbar.css" />
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css" />
  <link rel="stylesheet" href="../../components/footer/footer.css" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="./audit-trail.css" />
</head>

<body class="dashboard-page audit-trail">

  <!-- Components will be injected here -->
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>

  <main class="main admin-history-main container">
    <header class="page-head">
      <h1 class="page-title">Version History</h1>
      <p class="muted">Entry: <strong id="entryTitle">Loading…</strong> • ID <span id="entryId"><?= $artworkId ?: '—' ?></span></p>
      <div class="head-actions">
        <a id="backToArt" class="btn" href="../art-detail-page/art-detail-page.php?id=<?= $artworkId ?>">← Back to Art</a>
      </div>
    </header>

    <section class="history card" aria-labelledby="history-title">
      <header class="history__header">
        <h2 id="history-title">Text Changes</h2>
        
        <?php if ($fallbackUsed): ?>
            <p class="muted" style="margin-top:-6px">
                Showing the latest artwork with versions (no <code>artwork_id</code> provided).
            </p>
            <?php endif; ?>
      </header>

      <div class="history__grid">
        <aside class="history__list" aria-label="Versions">
          <div class="history__actions">
            <button class="btn btn-primary" id="btnCompare" disabled>Compare (select 2)</button>
            <button class="btn" id="btnRefresh">Refresh</button>
          </div>
          <ul id="versionList" class="timeline" role="list"></ul>
        </aside>

        <div class="history__diff">
          <div class="diff__header">
            <h3 class="diff__title">Compare</h3>
            <div class="diff__legend">
              <span class="legend legend--add">Added</span>
              <span class="legend legend--del">Removed</span>
            </div>
          </div>
          <div class="diff__body" id="diffOutput">
            <p class="muted">Select two versions on the left and click <strong>Compare</strong>.</p>
          </div>

          <div class="rollback">
            <label for="rollbackVersion" class="label">Rollback to:</label>
            <select id="rollbackVersion" class="select"></select>
            <button class="btn btn-danger" id="btnRollback">Rollback</button>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div id="footer-placeholder"></div>

  <script>
    window.AUDIT_ARTWORK_ID = <?= $artworkId ?>;
    window.CSRF = "<?= generateCSRFToken() ?>";
  </script>
  <!-- your page JS (wired to real APIs below) -->
  <script src="./audit-trail.js" defer></script>
  <script type="module" src="../../shared/js/loadComponents.js"></script>
 <script>
  window.AUDIT_ARTWORK_ID = <?= (int)$artworkId ?>;
  window.CSRF = "<?= generateCSRFToken() ?>";
</script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 2
Provided efficiency in repetitive tasks and formatting assistance.
#-# END COMMENT BLOCK #-# -->