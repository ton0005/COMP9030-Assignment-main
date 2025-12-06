<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2);
require_once $ROOT . '/inc/dbconn.inc.php';
require_once $ROOT . '/inc/session.inc.php';
require_once $ROOT . '/inc/csrf.inc.php';

header('Content-Type: application/json');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
  exit;
}

if (($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  echo json_encode(['ok' => false, 'error' => 'forbidden']);
  exit;
}

if (!validateCSRFToken($_POST['csrf'] ?? '')) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'bad_csrf']);
  exit;
}

$ids = $_POST['artwork_ids'] ?? [];
if (!is_array($ids)) {
  $ids = [ (int)($_POST['artwork_id'] ?? 0) ];
}
$ids = array_values(array_filter(array_map('intval', $ids), fn($v) => $v > 0));

$newStatus = $_POST['status'] ?? '';
$allowed   = ['Pending','Approved','Rejected']; // adjust if you have more
if (!in_array($newStatus, $allowed, true)) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'bad_status']);
  exit;
}

if (empty($ids)) {
  echo json_encode(['ok' => false, 'error' => 'no_ids']);
  exit;
}

$okIds = [];
$conn->begin_transaction();

try {
  $upd = $conn->prepare("UPDATE artworks SET status=? WHERE id=?");

  foreach ($ids as $artworkId) {
    $upd->bind_param('si', $newStatus, $artworkId);
    $upd->execute();

    if ($upd->affected_rows >= 0) { // update succeeds (even if same status)
      $okIds[] = $artworkId;

      // Hook: first approval => create v1 snapshot
      if (strcasecmp($newStatus, 'Approved') === 0) {
        require_once $ROOT . '/inc/audit_versions.inc.php';
        $who = [
          'user_id'   => (int)($_SESSION['user_id'] ?? 0),
          'full_name' => (string)($_SESSION['full_name'] ?? 'Admin'),
        ];
        snapshot_artwork_text($conn, (int)$artworkId, $who, 'create');
      }
    }
  }

  $upd->close();
  $conn->commit();

  echo json_encode(['ok' => true, 'updated' => $okIds]);
} catch (Throwable $e) {
  $conn->rollback();
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'server_error', 'message' => $e->getMessage()]);
}

/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 2
Provided ideas  that aligned with html file
#-# END COMMENT BLOCK #-# */
