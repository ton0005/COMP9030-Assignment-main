<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2); // /var/www/html/cycle3
require_once $ROOT . '/inc/dbconn.inc.php';
require_once $ROOT . '/inc/flash.inc.php';

// --- Access control (admin only; no redirect loops) ---
if (($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  exit('Admins only');
}

function esc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// ------------ filters ------------
$q       = trim($_GET['q'] ?? '');
$handled = $_GET['handled'] ?? ''; // '', '0', '1'
$page    = max(1, (int)($_GET['page'] ?? 1));
$limit   = 15;
$offset  = ($page - 1) * $limit;

$where   = [];
$params  = [];
$types   = '';

if ($q !== '') {
  $where[] = "(name LIKE CONCAT('%',?,'%') OR email LIKE CONCAT('%',?,'%') OR subject LIKE CONCAT('%',?,'%') OR message LIKE CONCAT('%',?,'%'))";
  $params[] = $q; $params[] = $q; $params[] = $q; $params[] = $q;
  $types  .= 'ssss';
}
if ($handled === '0' || $handled === '1') {
  $where[]  = "handled = ?";
  $params[] = (int)$handled;
  $types   .= 'i';
}
$whereSql = $where ? ('WHERE '.implode(' AND ', $where)) : '';

// count
$sqlCount = "SELECT COUNT(*) FROM contact_messages $whereSql";
$st = $conn->prepare($sqlCount);
if ($types) $st->bind_param($types, ...$params);
$st->execute();
$st->bind_result($total);
$st->fetch();
$st->close();

$totalPages = max(1, (int)ceil($total / $limit));

// fetch page
$sql = "
  SELECT id, name, email, subject, message, latitude, longitude, handled, created_at
  FROM contact_messages
  $whereSql
  ORDER BY created_at DESC, id DESC
  LIMIT ? OFFSET ?
";
$st = $conn->prepare($sql);
if ($types) {
  $types2 = $types . 'ii';
  $params2 = array_merge($params, [$limit, $offset]);
  $st->bind_param($types2, ...$params2);
} else {
  $st->bind_param('ii', $limit, $offset);
}
$st->execute();
$res = $st->get_result();
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
$st->close();

// build query string helper (keep filters when paging)
function qs_keep(array $overrides = []) {
  $qs = array_merge($_GET, $overrides);
  return http_build_query($qs);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Contact Report</title>

  <!-- Global CSS -->
  <link rel="stylesheet" href="../../shared/css/variables.css"/>
  <link rel="stylesheet" href="../../shared/css/reset.css"/>
  <link rel="stylesheet" href="../../shared/css/typography.css"/>
  <link rel="stylesheet" href="../../shared/css/utilities.css"/>

  <!-- Components -->
  <link rel="stylesheet" href="../../components/navbar/navbar.css"/>
  <link rel="stylesheet" href="../../components/sidebar/sidebar.css"/>
  <link rel="stylesheet" href="../../components/footer/footer.css"/>

  <style>
    .contact-toolbar { display:flex; gap:8px; align-items:center; margin:12px 0; flex-wrap:wrap; }
    .input, .select { padding:.55rem .7rem; border:1px solid #e5e7eb; border-radius:8px; font-size:.95rem; }
    .btn { border:1px solid #e5e7eb; background:#f3f4f6; color:#111827; padding:.55rem .8rem; border-radius:8px; cursor:pointer; }
    .btn-primary { background:#335dff; color:#fff; border-color:transparent; }
    .btn-danger { background:#b91c1c; color:#fff; border-color:transparent; }
    .card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:14px; }
    .msg-row { display:grid; grid-template-columns: 1fr auto; gap:8px; border-bottom:1px solid #f1f5f9; padding:12px 0; }
    .msg-row:last-child { border-bottom:0; }
    .meta { color:#6b7280; font-size:.9rem; }
    .chip { display:inline-block; border-radius:999px; padding:2px 10px; font-size:.8rem; }
    .chip--ok { background:#e6f8f0; color:#0f766e; border:1px solid #b6eddc; }
    .chip--warn { background:#fff6e6; color:#9a6700; border:1px solid #f5d697; }
    .break { white-space:pre-wrap; word-wrap:break-word; }
    .pagination { display:flex; gap:6px; margin:12px 0; flex-wrap:wrap; }
    .pagination a, .pagination span { padding:.4rem .7rem; border:1px solid #e5e7eb; border-radius:8px; text-decoration:none; }
    .pagination .current { background:#111827; color:#fff; border-color:#111827; }
  </style>
</head>
<body class="dashboard-page">
  <div id="navbar-placeholder"></div>
  <div id="sidebar-placeholder"></div>

  <main class="main">
    <h1 class="admin-dashboard-title">Contact Report</h1>
    <div class="flash"><?php displayFlashMessages(); ?></div>

    <form class="contact-toolbar" method="get">
      <input class="input" type="text" name="q" placeholder="Search text ..." value="<?= esc($q) ?>">
      <select class="select" name="handled">
        <option value="">All</option>
        <option value="0" <?= $handled==='0'?'selected':''; ?>>Unresolved</option>
        <option value="1" <?= $handled==='1'?'selected':''; ?>>Handled</option>
      </select>
      <button class="btn btn-primary" type="submit">Apply</button>
      <a class="btn" href="?">Reset</a>
    </form>

    <section class="card" aria-label="Messages">
      <?php if (!$rows): ?>
        <p class="meta">No contact messages found.</p>
      <?php else: ?>
        <?php foreach ($rows as $m): ?>
          <div class="msg-row">
            <div>
              <div>
                <strong><?= esc($m['subject']) ?></strong>
                <?php if ((int)$m['handled']): ?>
                  <span class="chip chip--ok">Handled</span>
                <?php else: ?>
                  <span class="chip chip--warn">Unresolved</span>
                <?php endif; ?>
              </div>
              <div class="meta">
                From: <?= esc($m['name']) ?> &lt;<?= esc($m['email']) ?>&gt;
                • <?= esc(date('d M Y, H:i', strtotime($m['created_at']))) ?>
                <?php if ($m['latitude'] !== null && $m['longitude'] !== null): ?>
                  • Coords: <?= esc($m['latitude']) ?>, <?= esc($m['longitude']) ?>
                <?php endif; ?>
              </div>
              <div class="break" style="margin-top:6px;"><?= nl2br(esc($m['message'])) ?></div>
            </div>

            <div style="display:flex; gap:8px; align-items:flex-start;">
              <?php if (!(int)$m['handled']): ?>
                <button class="btn btn-primary btn-handle" data-id="<?= (int)$m['id'] ?>">Mark Handled</button>
              <?php else: ?>
                <button class="btn btn-danger btn-unhandle" data-id="<?= (int)$m['id'] ?>">Mark Unresolved</button>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination" aria-label="Pagination">
        <?php for ($p=1; $p <= $totalPages; $p++): ?>
          <?php if ($p === $page): ?>
            <span class="current"><?= $p ?></span>
          <?php else: ?>
            <a href="?<?= qs_keep(['page'=>$p]) ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  </main>

  <div id="footer-placeholder"></div>

  <script>
    // attach click handlers for mark handled/unhandled
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('.btn-handle, .btn-unhandle');
      if (!btn) return;
      e.preventDefault();
      const id = btn.getAttribute('data-id');
      const newVal = btn.classList.contains('btn-handle') ? 1 : 0;

      const fd = new FormData();
      fd.append('id', id);
      fd.append('handled', newVal);

      try {
        const res = await fetch('./contact-report-update.php', {
    method: 'POST',
    body: fd,
    credentials: 'same-origin'
    });
        const j = await res.json();
        if (!res.ok || !j.success) {
          alert('Update failed: ' + (j.error || res.statusText));
          return;
        }
        // quick reload to reflect state
        location.reload();
      } catch (err) {
        alert('Network error: ' + err.message);
      }
    });
  </script>

  <script type="module" src="../../shared/js/loadComponents.js"></script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 2
Provided efficiency in repetitive tasks and formatting assistance.
#-# END COMMENT BLOCK #-# -->