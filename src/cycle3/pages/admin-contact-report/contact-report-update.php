<?php
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');

$ROOT = dirname(__DIR__, 2);
require_once $ROOT . '/inc/dbconn.inc.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  echo json_encode(['success'=>false,'error'=>'forbidden']); exit;
}

$id      = (int)($_POST['id'] ?? 0);
$handled = isset($_POST['handled']) ? (int)$_POST['handled'] : null;

if ($id <= 0 || ($handled !== 0 && $handled !== 1)) {
  http_response_code(400);
  echo json_encode(['success'=>false,'error'=>'bad_params']); exit;
}

try {
  $st = $conn->prepare("UPDATE contact_messages SET handled=? WHERE id=?");
  $st->bind_param('ii', $handled, $id);
  $st->execute();
  $ok = $st->affected_rows >= 0;
  $st->close();

  echo json_encode(['success'=>$ok]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}

// <!-- #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# -->