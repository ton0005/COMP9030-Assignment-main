<?php
/**
 * /cycle3/pages/artist-collections/collection_items_process.php
 * Plain-form endpoint for: add_item | remove_item | move_item
 * If POST "return" is provided, we redirect back there after success.
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();

/* ----- includes (via project root) ----- */
$APP_ROOT = dirname(__DIR__, 2); // -> /var/www/html/cycle3
require_once $APP_ROOT . '/inc/dbconn.inc.php';
require_once $APP_ROOT . '/inc/csrf.inc.php';
require_once $APP_ROOT . '/inc/session.inc.php';

function json_fail(string $msg, int $code=400): never {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode(['ok'=>false,'error'=>$msg]);
  exit;
}
function done(string $return='', array $payload=[]): never {
  if ($return !== '') { header('Location: '.$return); exit; }
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode(['ok'=>true] + $payload);
  exit;
}

/* ----- auth + csrf ----- */
$uid = (int)($_SESSION['user_id'] ?? $_SESSION['uid'] ?? 0);
if ($uid <= 0) json_fail('Not authenticated', 401);
if (!validateCSRFToken($_POST['csrf'] ?? '')) json_fail('Invalid CSRF token', 403);

/* ----- inputs ----- */
$action        = $_POST['action']        ?? '';
$collection_id = (int)($_POST['collection_id'] ?? 0);
$redirectTo    = trim((string)($_POST['return'] ?? ''));
if ($collection_id <= 0) json_fail('Invalid collection');

/* ----- ownership guard ----- */
$stmt = $conn->prepare('SELECT owner_id FROM collections WHERE id=? LIMIT 1');
$stmt->bind_param('i', $collection_id);
$stmt->execute();
$owner = $stmt->get_result()->fetch_column();
$stmt->close();
if ((int)$owner !== $uid) json_fail('Not allowed', 403);

/* ======================== add_item ======================== */
if ($action === 'add_item') {
  $artwork_id = (int)($_POST['artwork_id'] ?? 0);
  if ($artwork_id <= 0) done($redirectTo, ['skipped'=>true]);

  // append at end
  $stmt = $conn->prepare('SELECT COALESCE(MAX(position), 0) + 1 FROM collection_items WHERE collection_id=?');
  $stmt->bind_param('i', $collection_id);
  $stmt->execute();
  $pos = (int)$stmt->get_result()->fetch_column();
  $stmt->close();

  $stmt = $conn->prepare('INSERT INTO collection_items (collection_id, artwork_id, position, added_at) VALUES (?,?,?,NOW())');
  $stmt->bind_param('iii', $collection_id, $artwork_id, $pos);
  if (!$stmt->execute()) {
    // duplicate friendly: treat as success for UX
    if ($conn->errno === 1062) done($redirectTo, ['duplicate'=>true]);
    json_fail('Insert failed.');
  }
  $stmt->close();

  done($redirectTo, ['item'=>['artwork_id'=>$artwork_id,'position'=>$pos]]);
}

/* ======================== remove_item ======================== */
if ($action === 'remove_item') {
  $artwork_id = (int)($_POST['artwork_id'] ?? 0);
  if ($artwork_id <= 0) done($redirectTo, ['skipped'=>true]);

  $stmt = $conn->prepare('DELETE FROM collection_items WHERE collection_id=? AND artwork_id=? LIMIT 1');
  $stmt->bind_param('ii', $collection_id, $artwork_id);
  $stmt->execute();
  $stmt->close();

  done($redirectTo);
}

/* ======================== move_item ======================== */
if ($action === 'move_item') {
  $artwork_id = (int)($_POST['artwork_id'] ?? 0);
  $dir        = $_POST['dir'] ?? '';
  if ($artwork_id <= 0 || !in_array($dir, ['up','down'], true)) done($redirectTo, ['skipped'=>true]);

  // current position
  $stmt = $conn->prepare('SELECT position FROM collection_items WHERE collection_id=? AND artwork_id=?');
  $stmt->bind_param('ii', $collection_id, $artwork_id);
  $stmt->execute();
  $pos = $stmt->get_result()->fetch_column();
  $stmt->close();
  if ($pos === null) done($redirectTo, ['nochange'=>true]);
  $pos = (int)$pos;

  // neighbor
  if ($dir === 'up') {
    $stmt = $conn->prepare('SELECT artwork_id, position FROM collection_items WHERE collection_id=? AND position < ? ORDER BY position DESC LIMIT 1');
  } else {
    $stmt = $conn->prepare('SELECT artwork_id, position FROM collection_items WHERE collection_id=? AND position > ? ORDER BY position ASC LIMIT 1');
  }
  $stmt->bind_param('ii', $collection_id, $pos);
  $stmt->execute();
  $nbr = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  if (!$nbr) done($redirectTo, ['nochange'=>true]);

  // swap
  $conn->begin_transaction();
  try {
    $stmt = $conn->prepare('UPDATE collection_items SET position=? WHERE collection_id=? AND artwork_id=?');
    $stmt->bind_param('iii', $nbr['position'], $collection_id, $artwork_id);
    $stmt->execute();
    $stmt->bind_param('iii', $pos, $collection_id, $nbr['artwork_id']);
    $stmt->execute();
    $stmt->close();
    $conn->commit();
  } catch (Throwable $e) {
    $conn->rollback();
    json_fail('Move failed.');
  }

  done($redirectTo, ['moved'=>true]);
}

json_fail('Unsupported action', 405);


//  #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# 