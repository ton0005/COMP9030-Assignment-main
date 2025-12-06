<?php
// POST-only handler for create/rename/delete collections
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2); // /var/www/html/cycle3
require_once $ROOT . '/inc/dbconn.inc.php';   // $conn (MySQLi)
require_once $ROOT . '/inc/csrf.inc.php';
require_once $ROOT . '/inc/flash.inc.php';

// Normalize session user id (support both keys during dev)
function current_user_id(): int {
  return (int)($_SESSION['user_id'] ?? $_SESSION['uid'] ?? 0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (!validateCSRFToken($_POST['_token'] ?? '')) { http_response_code(400); exit('Bad CSRF'); }

$uid = current_user_id();
if ($uid <= 0) {
  header('Location: /cycle3/index.php'); // absolute
  exit;
}

$action = $_POST['_action'] ?? '';

try {
  if ($action === 'create') {
    $title = trim((string)($_POST['title'] ?? ''));
    $desc  = trim((string)($_POST['description'] ?? ''));
    if ($title === '') throw new RuntimeException('Title is required.');
    if (mb_strlen($title) > 500) throw new RuntimeException('Title must be ≤ 500 chars.');

    $stmt = $conn->prepare(
      "INSERT INTO collections (owner_id, title, description, created_at)
       VALUES (?, ?, ?, NOW())"
    );
    if (!$stmt) throw new RuntimeException('DB error: '.$conn->error);
    $stmt->bind_param('iss', $uid, $title, $desc);
    if (!$stmt->execute()) throw new RuntimeException('DB error: '.$stmt->error);
    $stmt->close();

    setFlashMessage('success', 'Collection created.');
  }
  elseif ($action === 'rename') {
    $cid   = (int)($_POST['collection_id'] ?? 0);
    $title = trim((string)($_POST['title'] ?? ''));
    if (!$cid || $title === '') throw new RuntimeException('Invalid rename.');
    if (mb_strlen($title) > 500) throw new RuntimeException('Title must be ≤ 500 chars.');

    $stmt = $conn->prepare("UPDATE collections SET title=? WHERE id=? AND owner_id=?");
    if (!$stmt) throw new RuntimeException('DB error: '.$conn->error);
    $stmt->bind_param('sii', $title, $cid, $uid);
    if (!$stmt->execute()) throw new RuntimeException('DB error: '.$stmt->error);
    $affected = $stmt->affected_rows;
    $stmt->close();

    if ($affected <= 0) throw new RuntimeException('Not found or not yours.');
    setFlashMessage('success', 'Collection renamed.');
  }
  elseif ($action === 'delete') {
    $cid = (int)($_POST['collection_id'] ?? 0);
    if (!$cid) throw new RuntimeException('Invalid delete.');

    // delete items first (ok even if FK cascade exists)
    $stmt = $conn->prepare("DELETE FROM collection_items WHERE collection_id=?");
    if (!$stmt) throw new RuntimeException('DB error: '.$conn->error);
    $stmt->bind_param('i', $cid);
    if (!$stmt->execute()) throw new RuntimeException('DB error: '.$stmt->error);
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM collections WHERE id=? AND owner_id=?");
    if (!$stmt) throw new RuntimeException('DB error: '.$conn->error);
    $stmt->bind_param('ii', $cid, $uid);
    if (!$stmt->execute()) throw new RuntimeException('DB error: '.$stmt->error);
    $affected = $stmt->affected_rows;
    $stmt->close();

    if ($affected <= 0) throw new RuntimeException('Not found or not yours.');
    setFlashMessage('success', 'Collection deleted.');
  }
  else {
    throw new RuntimeException('Unknown action.');
  }

} catch (Throwable $e) {
  setFlashMessage('error', $e->getMessage());
}

// Absolute redirect back to the page (avoid accidental landing-page route)
header('Location: /cycle3/pages/artist-collections/artist-collections.php');
exit;

//  #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# 