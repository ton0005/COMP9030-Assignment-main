<?php
// Add an artwork to the user's default collection (creates one if missing)

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../inc/dbconn.inc.php';
require_once __DIR__ . '/../../inc/csrf.inc.php';
require_once __DIR__ . '/../../inc/flash.inc.php';

function current_user_id(): int { return (int)($_SESSION['user_id'] ?? 0); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) { http_response_code(403); setFlashMessage('error','Security token invalid.'); header('Location: ' . ($_POST['return_to'] ?? '../artist-collections/artist-collections.php')); exit; }

$uid = current_user_id();
if ($uid <= 0) { header('Location: ../login/login.php'); exit; }

$artworkId = (int)($_POST['artwork_id'] ?? 0);
$returnTo  = (string)($_POST['return_to'] ?? '../artist-collections/artist-collections.php');
$existingCollection = (int)($_POST['collection_id'] ?? 0);
$newCollectionTitle = trim((string)($_POST['collection_title'] ?? ''));
// Sanitize return path: allow only same-site relative paths
if (stripos($returnTo, '://') !== false || str_starts_with($returnTo, '//')) {
  $returnTo = '../artist-collections/artist-collections.php';
}
// Prevent header injection
$returnTo = str_replace(["\r", "\n"], '', $returnTo);
if ($artworkId <= 0) { setFlashMessage('error','Invalid artwork.'); header('Location: ' . $returnTo); exit; }

// Resolve target collection: existing from dropdown, or create new title, or fallback to default "Saved"
$collectionId = 0;
if ($existingCollection > 0) {
  // Verify ownership
  if ($stmt = $conn->prepare('SELECT id FROM collections WHERE id=? AND owner_id=?')) {
    $stmt->bind_param('ii', $existingCollection, $uid);
    $stmt->execute();
    $stmt->bind_result($cid);
    if ($stmt->fetch()) { $collectionId = (int)$cid; }
    $stmt->close();
  }
}
elseif ($newCollectionTitle !== '') {
  if (mb_strlen($newCollectionTitle) > 500) $newCollectionTitle = mb_substr($newCollectionTitle, 0, 500);
  if ($stmt = $conn->prepare('INSERT INTO collections (owner_id, title, description, created_at) VALUES (?, ?, "", NOW())')) {
    $stmt->bind_param('is', $uid, $newCollectionTitle);
    $stmt->execute();
    $collectionId = (int)$stmt->insert_id;
    $stmt->close();
  }
}
if (!$collectionId) {
  if ($stmt = $conn->prepare('SELECT id FROM collections WHERE owner_id=? AND title="Saved" LIMIT 1')) {
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $stmt->bind_result($collectionId);
    if ($stmt->fetch()) {}
    $stmt->close();
  }
  if (!$collectionId) {
    if ($stmt = $conn->prepare('INSERT INTO collections (owner_id, title, description, created_at) VALUES (?, "Saved", "Saved artworks", NOW())')) {
      $stmt->bind_param('i', $uid);
      $stmt->execute();
      $collectionId = (int)$stmt->insert_id;
      $stmt->close();
    }
  }
}

// Insert if not already present
if ($collectionId) {
  if ($stmt = $conn->prepare('INSERT IGNORE INTO collection_items (collection_id, artwork_id, added_at) VALUES (?, ?, NOW())')) {
    $stmt->bind_param('ii', $collectionId, $artworkId);
    $stmt->execute();
    $added = $stmt->affected_rows > 0;
    $stmt->close();
    if ($added) setFlashMessage('success','Saved to your collection.'); else setFlashMessage('info','Already in your collection.');
  }
}

header('Location: ' . $returnTo);
exit;

//  #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# 