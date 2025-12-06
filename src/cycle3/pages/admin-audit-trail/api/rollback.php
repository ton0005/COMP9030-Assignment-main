<?php
// /cycle3/pages/admin-audit-trail/api/rollback.php
if (session_status() === PHP_SESSION_NONE) session_start();

// Always produce JSON and suppress HTML errors
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Catch fatals and convert to JSON
ob_start();
register_shutdown_function(function () {
  $last = error_get_last();
  if ($last && in_array($last['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
    http_response_code(500);
    // clean anything already in the buffer to avoid mixing HTML/JSON
    while (ob_get_level()) ob_end_clean();
    echo json_encode(['ok' => false, 'error' => 'fatal: '.$last['message']]);
  } else {
    // flush whatever normal output we created
    while (ob_get_level() > 1) ob_end_flush();
    ob_end_flush();
  }
});

$ROOT = dirname(__DIR__, 3);
require_once $ROOT . '/inc/dbconn.inc.php';
require_once $ROOT . '/inc/session.inc.php';
require_once $ROOT . '/inc/audit_versions.inc.php';

try {
  if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'forbidden']); exit;
  }
  if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed']); exit;
  }

  $artworkId = (int)($_POST['artwork_id'] ?? 0);
  $version   = (int)($_POST['version'] ?? $_POST['version_no'] ?? 0);
  if ($artworkId <= 0 || $version <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'bad_params']); exit;
  }

  $who = [
    'user_id'   => (int)($_SESSION['user_id'] ?? 0),
    'full_name' => (string)($_SESSION['full_name'] ?? 'Admin'),
  ];

  $ok = rollback_to_version($conn, $artworkId, $version, $who);
  if (!$ok) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'not_found_or_no_change']); exit;
  }

  echo json_encode(['ok' => true]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}


// <!-- #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# -->