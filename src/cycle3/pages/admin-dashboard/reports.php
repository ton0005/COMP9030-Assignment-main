<?php
require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";
require_once "../../inc/csrf.inc.php";
require_once "../../inc/flash.inc.php";
require_once "../../inc/url.inc.php";

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    header("Location: ../login/login.php");
    exit();
}
if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

$csrf = generateCSRFToken();

// Actions (status updates, warn artist email, remove artwork, reject report)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  requireValidCSRFToken($_POST['csrf_token'] ?? null, false);
  $action = $_POST['action'] ?? '';
  $rid = (int)($_POST['id'] ?? 0);           // report id
  $artworkId = (int)($_POST['artwork_id'] ?? 0);
  $adminId = (int)($_SESSION['user_id'] ?? 0);
  $notes = trim((string)($_POST['admin_notes'] ?? ''));

  // Helper to get artist info for an artwork
  $artistEmail = null; $artistName = null; $artTitle = null;
  if ($artworkId > 0) {
    if ($st = mysqli_prepare($conn, "SELECT u.email, u.full_name, a.title FROM artworks a JOIN users u ON u.id = a.artist_id WHERE a.id = ?")) {
      mysqli_stmt_bind_param($st, 'i', $artworkId);
      mysqli_stmt_execute($st);
      $resA = mysqli_stmt_get_result($st);
      if ($resA && ($rowA = mysqli_fetch_assoc($resA))) {
        $artistEmail = $rowA['email'] ?? null;
        $artistName = $rowA['full_name'] ?? null;
        $artTitle = $rowA['title'] ?? null;
      }
      mysqli_stmt_close($st);
    }
  }

  if ($action === 'warn_artist' && $artworkId && $artistEmail) {
    // Attempt to send email (may depend on server config)
    $subject = "Warning regarding your artwork: ".$artTitle;
    $message = "Dear ".$artistName.",\n\nWe received reports regarding your artwork '".$artTitle."'. Please review our guidelines and update or respond as needed.\n\nRegards,\nAdmin";
    @mail($artistEmail, $subject, $message, "From: no-reply@example.com\r\n");
    // Mark all pending reports for this artwork as resolved
    if ($st = mysqli_prepare($conn, "UPDATE artwork_reports SET status='resolved', admin_notes='Artist warned', reviewed_by=?, reviewed_at=NOW() WHERE artwork_id=? AND status='pending'")) {
      mysqli_stmt_bind_param($st, 'ii', $adminId, $artworkId);
      mysqli_stmt_execute($st);
      mysqli_stmt_close($st);
    }
    setSuccessMessage("Warn email sent to ".$artistEmail." and reports marked as resolved.");
  } elseif ($action === 'remove_artwork' && $artworkId) {
    // Mark all reports for this artwork as resolved before deleting
    if ($st = mysqli_prepare($conn, "UPDATE artwork_reports SET status='resolved', admin_notes='Artwork removed', reviewed_by=?, reviewed_at=NOW() WHERE artwork_id=? AND status='pending'")) {
      mysqli_stmt_bind_param($st, 'ii', $adminId, $artworkId);
      mysqli_stmt_execute($st);
      mysqli_stmt_close($st);
    }
    // Delete the artwork (cascades should clean up related rows)
    if ($st = mysqli_prepare($conn, "DELETE FROM artworks WHERE id = ?")) {
      mysqli_stmt_bind_param($st, 'i', $artworkId);
      mysqli_stmt_execute($st);
      $affected = mysqli_stmt_affected_rows($st);
      mysqli_stmt_close($st);
      if ($affected > 0) {
        if ($artistEmail) {
          $subject = "Artwork removed: ".$artTitle;
          $message = "Dear ".$artistName.",\n\nYour artwork '".$artTitle."' has been removed due to policy violations.\nIf you believe this was a mistake, please contact support.\n\nRegards,\nAdmin";
          @mail($artistEmail, $subject, $message, "From: no-reply@example.com\r\n");
        }
        setSuccessMessage("Artwork removed successfully and artist notified.");
      } else {
        setErrorMessage("Failed to remove artwork.");
      }
    }
  } elseif ($action === 'reject' && $rid && $adminId) {
    if ($stmt = mysqli_prepare($conn, "UPDATE artwork_reports SET status='resolved', admin_notes=?, reviewed_by=?, reviewed_at=NOW() WHERE id=?")) {
      $rejectNotes = 'Report rejected: ' . $notes;
      mysqli_stmt_bind_param($stmt, 'sii', $rejectNotes, $adminId, $rid);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
      setInfoMessage("Report #".$rid." has been rejected and marked as resolved.");
    }
  } elseif ($action === 'resolve' && $rid && $adminId) {
    if ($stmt = mysqli_prepare($conn, "UPDATE artwork_reports SET status='resolved', admin_notes=?, reviewed_by=?, reviewed_at=NOW() WHERE id=?")) {
      mysqli_stmt_bind_param($stmt, 'sii', $notes, $adminId, $rid);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
      setSuccessMessage("Report #".$rid." has been resolved.");
    }
  }
}

// Filters
$q = trim((string)($_GET['q'] ?? ''));
$statusFilter = trim((string)($_GET['status'] ?? 'pending')); // Default to 'pending'
$allowedStatus = ['pending','resolved'];
if (!in_array($statusFilter, $allowedStatus, true)) {
  $statusFilter = 'pending'; // Fallback to 'pending' if invalid
}

// Count reports by artwork for severity indicator
$reportCounts = [];
if ($resCnt = mysqli_query($conn, "SELECT artwork_id, COUNT(*) AS c FROM artwork_reports GROUP BY artwork_id")) {
  while ($r = mysqli_fetch_assoc($resCnt)) { $reportCounts[(int)$r['artwork_id']] = (int)$r['c']; }
  mysqli_free_result($resCnt);
}

// Fetch rows with optional filters and include first image url via scalar subquery
$rows = [];
$baseSql = "SELECT ar.id, ar.artwork_id, a.title AS artwork_title,
  (SELECT ai.url FROM artwork_images ai WHERE ai.artwork_id = ar.artwork_id ORDER BY ai.id ASC LIMIT 1) AS artwork_image_url,
  ar.reporter_id, u.full_name AS reporter_name, u.email AS reporter_email,
  ar.reason, ar.description, ar.status, ar.admin_notes, ar.reviewed_by, ar.reviewed_at, ar.created_at
  FROM artwork_reports ar
  JOIN artworks a ON a.id = ar.artwork_id
  JOIN users u ON u.id = ar.reporter_id
  WHERE ar.status = ?";

$types = 's';
$bind1 = $statusFilter;
$bind2 = null;
$bind3 = null;

if ($q !== '') {
  $baseSql .= " AND (a.title LIKE ? OR u.full_name LIKE ?)"; 
  $types .= 'ss'; 
  $like = "%".$q."%"; 
  $bind2 = $like; 
  $bind3 = $like;
}
$baseSql .= " ORDER BY ar.created_at DESC";

$stmt = mysqli_prepare($conn, $baseSql);
if ($stmt) {
  if ($types === '') {
    // no binds
  } elseif ($types === 's') {
    mysqli_stmt_bind_param($stmt, 's', $bind1);
  } elseif ($types === 'ss') {
    mysqli_stmt_bind_param($stmt, 'ss', $bind2, $bind3);
  } elseif ($types === 'sss') {
    mysqli_stmt_bind_param($stmt, 'sss', $bind1, $bind2, $bind3);
  }
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  if ($res) {
    while ($row = mysqli_fetch_assoc($res)) { $rows[] = $row; }
    mysqli_free_result($res);
  }
  mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Artwork Reports</title>
  <link rel="stylesheet" href="../../shared/css/variables.css" />
  <link rel="stylesheet" href="../../shared/css/reset.css" />
  <link rel="stylesheet" href="../../shared/css/typography.css" />
  <link rel="stylesheet" href="../../shared/css/utilities.css" />
  <link rel="stylesheet" href="../../components/navbar/navbar.css" />
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css" />
  <link rel="stylesheet" href="../../components/footer/footer.css" />
  <style>
    .reports-page { max-width: var(--container-width); margin: 0 auto; padding: 16px 24px; }
    .controls { display:flex; gap:12px; align-items:center; margin-bottom: 16px; }
    .search { position: relative; flex: 1; }
    .search input { width: 100%; padding: 12px 16px 12px 44px; border: 1px solid var(--border); border-radius: 10px; font-size: 15px; }
    .search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; }
    .tabs { display:flex; gap:10px; }
    .tab { padding: 10px 14px; border:1px solid var(--border); border-radius: 10px; background:#f9fafb; color:#111; font-weight: 500; text-decoration:none; font-size: 13px; }
    .tab.active { background:#324ED8; color:#fff; border-color:#324ED8; }

    .report-card { border:1px solid #edf0f4; border-radius: 12px; padding: 16px; background:#fff; box-shadow: 0 1px 0 rgba(17,24,39,0.02); margin-bottom: 16px; }
    .report-header { display:flex; align-items:center; gap:12px; }
    .thumb { width: 64px; height:64px; border-radius: 8px; object-fit: cover; background:#f3f4f6; border:1px solid #eee; }
    .title-row { display:flex; align-items:center; gap:10px; }
    .title-row h3 { margin: 0; font-size: 18px; }
    .status-pill { display:inline-block; padding: 3px 8px; border-radius: 999px; font-size: 12px; text-transform: lowercase; }
    .status-pending { background:#FFF4D6; color:#b45309; }
    .status-under_review { background:#E6F0FF; color:#1d4ed8; }
    .status-resolved { background:#E9FCEB; color:#166534; }
    .status-dismissed { background:#FFE5E5; color:#b91c1c; }
    .meta { display:flex; gap:16px; color:#6b7280; font-size: 13px; margin-top: 4px; flex-wrap: wrap; }
    .danger-badge { margin-left: auto; display:flex; align-items:center; gap:6px; font-weight:600; font-size:12px; color:#DC2626; }
    .danger-badge.medium { color:#EA580C; }

    .report-body { background:#f8fafc; border:1px solid #eef2f7; border-radius: 12px; padding: 12px 14px; margin: 12px 0; }
    .report-body .row { display:flex; gap:6px; margin: 6px 0; color:#1f2937; }
    .report-body .row span.label { color:#374151; font-weight:600; min-width: 84px; }

    .actions { display:flex; gap:12px; margin-top: 8px; flex-wrap: wrap; }
    .btn { padding: 10px 16px; border-radius: 10px; border:1px solid transparent; font-weight:600; font-size:14px; text-decoration:none; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; height: 40px; line-height: 1; }
    .btn-primary { background:#324ED8; color:#fff; }
    .btn-warning { background:#f59e0b; color:#fff; }
    .btn-danger { background:#dc2626; color:#fff; }
    .btn-dark { background:#374151; color:#fff; }
    .btn:hover { opacity:.95; }

    .empty { padding: 32px; text-align:center; color:#6b7280; }

    /* Preview modal */
    .modal{position:fixed;inset:0;display:none;z-index:9999}
    .modal.open{display:flex;align-items:center;justify-content:center}
    .modal__backdrop{position:absolute;inset:0;background:rgba(0,0,0,.5)}
    .modal__content{position:relative;z-index:1;width:90%;max-width:1000px;height:80vh;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 20px 40px rgba(0,0,0,.25)}
    .modal__header{display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-bottom:1px solid #eee}
    .modal__close{background:none;border:0;font-size:22px;line-height:1;padding:6px;cursor:pointer}
    .modal__body{height:calc(100% - 46px)}
    .modal__body iframe{width:100%;height:100%;border:0}

    /* Confirmation modal */
    .confirm-modal__content{max-width:500px;height:auto;padding:24px}
    .confirm-modal__body{height:auto;padding:16px 0}
    .confirm-modal__text{font-size:16px;color:#374151;line-height:1.6;margin-bottom:20px}
    .confirm-modal__actions{display:flex;gap:12px;justify-content:flex-end}
  </style>
</head>
<body class="dashboard-page">
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>
  <main class="main admin-dashboard-main-content">
    <?php displayFlashMessages(); ?>
    <section class="reports-page">
      <div class="controls">
        <form class="search" method="get" action="">
          <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input type="text" name="q" placeholder="Search by artwork title or artist name..." value="<?php echo htmlspecialchars($q); ?>" />
          <?php if ($statusFilter !== ''): ?><input type="hidden" name="status" value="<?php echo htmlspecialchars($statusFilter); ?>" /><?php endif; ?>
        </form>
        <nav class="tabs" aria-label="Filter by status">
          <?php
            $base = 'reports.php';
            $qParam = $q !== '' ? '&q='.urlencode($q) : '';
          ?>
          <a class="tab <?php echo $statusFilter==='pending'?'active':''; ?>" href="<?php echo $base; ?>?status=pending<?php echo $qParam; ?>">Pending</a>
          <a class="tab <?php echo $statusFilter==='resolved'?'active':''; ?>" href="<?php echo $base; ?>?status=resolved<?php echo $qParam; ?>">Resolved</a>
        </nav>
      </div>

      <?php if (empty($rows)): ?>
        <div class="empty">No reports found.</div>
      <?php else: ?>
        <?php foreach ($rows as $r):
          $aid = (int)$r['artwork_id'];
          $count = $reportCounts[$aid] ?? 1;
          $sev = $count >= 3 ? 'HIGH' : ($count === 2 ? 'MEDIUM' : '');
          $sevClass = $count >= 3 ? '' : 'medium';
          $img = $r['artwork_image_url'] ? normalize_image_url($r['artwork_image_url']) : normalize_image_url('shared/assets/logo.webp');
        ?>
        <article class="report-card">
          <header class="report-header">
            <img class="thumb" src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($r['artwork_title']); ?>" />
            <div style="flex:1;">
              <div class="title-row">
                <h3><?php echo htmlspecialchars($r['artwork_title']); ?></h3>
                <span class="status-pill status-<?php echo htmlspecialchars($r['status']); ?>"><?php echo htmlspecialchars(str_replace('_',' ', $r['status'])); ?></span>
                <?php if ($sev): ?>
                  <span class="danger-badge <?php echo $sevClass; ?>" title="Severity based on number of reports">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    <?php echo $sev; ?>
                  </span>
                <?php endif; ?>
              </div>
              <div class="meta">
                <div><?php echo htmlspecialchars($r['reporter_name'] ?: 'User'); ?></div>
                <div><?php echo htmlspecialchars(substr($r['created_at'],0,10)); ?></div>
                <div><?php echo $count; ?> report<?php echo $count>1?'s':''; ?></div>
              </div>
            </div>
          </header>
          <div class="report-body">
            <div class="row"><span class="label">Reason:</span> <span><?php echo htmlspecialchars(ucwords(str_replace('_',' ', $r['reason']))); ?></span></div>
            <div class="row"><span class="label">Details:</span> <span><?php echo htmlspecialchars($r['description'] ?: '—'); ?></span></div>
            <div class="row"><span class="label">Reported by:</span> <span><?php echo htmlspecialchars($r['reporter_name'] ?: 'User'); ?></span></div>
          </div>
          <div class="actions">
            <a class="btn btn-primary btn-view" href="javascript:void(0)" onclick="return false;" data-url="../art-detail-page/art-detail-page.php?id=<?php echo (int)$r['artwork_id']; ?>&preview=1" data-artwork-id="<?php echo (int)$r['artwork_id']; ?>" role="button">
              View Details
            </a>
            <form method="post" action="" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>" />
              <input type="hidden" name="action" value="warn_artist" />
              <input type="hidden" name="artwork_id" value="<?php echo (int)$r['artwork_id']; ?>" />
              <button type="submit" class="btn btn-warning">Warn Artist</button>
            </form>
            <form method="post" action="" class="form-remove" style="display:inline" data-artwork-title="<?php echo htmlspecialchars($r['artwork_title']); ?>">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>" />
              <input type="hidden" name="action" value="remove_artwork" />
              <input type="hidden" name="artwork_id" value="<?php echo (int)$r['artwork_id']; ?>" />
              <button type="button" class="btn btn-danger btn-remove" data-artwork-id="<?php echo (int)$r['artwork_id']; ?>" data-artwork-title="<?php echo htmlspecialchars($r['artwork_title']); ?>">Remove Artwork</button>
            </form>
            <form method="post" action="" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>" />
              <input type="hidden" name="action" value="reject" />
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>" />
              <input type="hidden" name="admin_notes" value="" />
              <button type="submit" class="btn btn-dark">Reject</button>
            </form>
          </div>
        </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>
  
  <!-- Preview Modal -->
  <div class="modal" id="previewModal" role="dialog" aria-modal="true" aria-labelledby="previewTitle" aria-hidden="true">
    <div class="modal__backdrop" data-close="preview"></div>
    <div class="modal__content">
      <header class="modal__header">
        <h3 id="previewTitle">Artwork Preview</h3>
        <button class="modal__close" type="button" aria-label="Close" data-close="preview">×</button>
      </header>
      <div class="modal__body">
  <iframe id="previewFrame" src="about:blank" title="Artwork Detail" sandbox="allow-scripts allow-forms"></iframe>
      </div>
    </div>
  </div>

  <!-- Confirmation Modal -->
  <div class="modal" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal__backdrop" data-close="confirm"></div>
    <div class="modal__content confirm-modal__content">
      <header class="modal__header">
        <h3 id="confirmTitle">Confirm Removal</h3>
        <button class="modal__close" type="button" aria-label="Close" data-close="confirm">×</button>
      </header>
      <div class="modal__body confirm-modal__body">
        <p class="confirm-modal__text" id="confirmText">Are you sure you want to remove this artwork? This action cannot be undone and the artist will be notified via email.</p>
        <div class="confirm-modal__actions">
          <button type="button" class="btn btn-dark" data-close="confirm">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmRemoveBtn">Remove Artwork</button>
        </div>
      </div>
    </div>
  </div>

  <div id="footer-placeholder"></div>
  <script type="module" src="../../shared/js/loadComponents.js"></script>
  <script>
    (function adminReportActions(){
      // Preview Modal
      const modal = document.getElementById('previewModal');
      const frame = document.getElementById('previewFrame');
      function openModal(url){ if(!modal||!frame) return; frame.src=url; modal.classList.add('open'); modal.setAttribute('aria-hidden','false'); }
      function closeModal(){ if(!modal||!frame) return; frame.src='about:blank'; modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); }
      document.addEventListener('click', function(e){
        const t = e.target.closest('[data-close="preview"]');
        if (t) { closeModal(); }
      });

      // Confirmation Modal
      const confirmModal = document.getElementById('confirmModal');
      const confirmText = document.getElementById('confirmText');
      const confirmBtn = document.getElementById('confirmRemoveBtn');
      let pendingForm = null;

      function openConfirmModal(form, artworkTitle){
        if(!confirmModal || !confirmText || !confirmBtn) return;
        pendingForm = form;
        confirmText.textContent = `Are you sure you want to remove "${artworkTitle}"? This action cannot be undone and the artist will be notified via email.`;
        confirmModal.classList.add('open');
        confirmModal.setAttribute('aria-hidden','false');
      }
      function closeConfirmModal(){
        if(!confirmModal) return;
        confirmModal.classList.remove('open');
        confirmModal.setAttribute('aria-hidden','true');
        pendingForm = null;
      }
      document.addEventListener('click', function(e){
        const t = e.target.closest('[data-close="confirm"]');
        if (t) { closeConfirmModal(); }
      });
      confirmBtn.addEventListener('click', function(){
        if (pendingForm) {
          pendingForm.submit();
        }
        closeConfirmModal();
      });

      // Handle Remove Artwork button clicks
      document.addEventListener('click', function(e){
        const btn = e.target.closest('.btn-remove');
        if (!btn) return;
        e.preventDefault();
        const form = btn.closest('form.form-remove');
        const artworkTitle = btn.getAttribute('data-artwork-title') || 'this artwork';
        if (form) {
          openConfirmModal(form, artworkTitle);
        }
      });

      // Capture-phase listener to block any default navigation early
      function intercept(ev){
        const el = ev.target.closest('.btn-view');
        if (!el) return;
        ev.preventDefault();
        if (ev.stopImmediatePropagation) ev.stopImmediatePropagation();
        ev.stopPropagation();
        let url = el.getAttribute('data-url');
        if (!url) {
          const id = el.getAttribute('data-artwork-id');
          if (id) url = `../art-detail-page/art-detail-page.php?id=${encodeURIComponent(id)}&preview=1`;
        }
        if (!url) return;
        openModal(url);
      }
      document.addEventListener('click', intercept, true);
      document.addEventListener('auxclick', intercept, true);
      document.addEventListener('mousedown', intercept, true);
      document.addEventListener('touchstart', intercept, true);
      document.addEventListener('keydown', function(ev){
        if (ev.key === 'Enter' || ev.key === ' ') intercept(ev);
      }, true);
      document.addEventListener('keyup', function(ev){
        if (ev.key === 'Enter' || ev.key === ' ') intercept(ev);
      }, true);
      document.addEventListener('dragstart', function(ev){
        const el = ev.target.closest('.btn-view'); if (!el) return; ev.preventDefault(); ev.stopImmediatePropagation?.(); ev.stopPropagation();
      }, true);

      // ESC key to close modals
      document.addEventListener('keydown', function(e){ 
        if(e.key==='Escape') {
          if(confirmModal && confirmModal.classList.contains('open')) closeConfirmModal();
          else if(modal && modal.classList.contains('open')) closeModal();
        }
      });
    })();
  </script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 1
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->