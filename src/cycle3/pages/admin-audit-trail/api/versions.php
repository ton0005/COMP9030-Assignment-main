<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

$ROOT = dirname(__DIR__, 3);
require_once $ROOT . '/inc/dbconn.inc.php';

// admin guard
if (($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  echo json_encode(['error'=>'forbidden']); exit;
}

$artworkId = (int)($_GET['artwork_id'] ?? 0);
if ($artworkId <= 0) { echo json_encode(['entryTitle'=>'','versions'=>[]]); exit; }

// fetch artwork title
$title = '';
if ($st = $conn->prepare("SELECT title FROM artworks WHERE id=?")) {
  $st->bind_param('i', $artworkId);
  $st->execute();
  $st->bind_result($title);
  $st->fetch();
  $st->close();
}

// fetch versions (newest first)
$sql = "SELECT id, version_no, source, edited_by, edited_name, created_at, title, description, details
        FROM artwork_versions
        WHERE artwork_id=?
        ORDER BY version_no DESC";
$st = $conn->prepare($sql);
$st->bind_param('i', $artworkId);
$st->execute();
$res = $st->get_result();

$versions = [];
while ($r = $res->fetch_assoc()) {
  $versions[] = [
    'id'           => (int)$r['id'],
    'version'      => (int)$r['version_no'],
    'source'       => $r['source'],
    'editedById'   => (int)$r['edited_by'],
    'editedByName' => $r['edited_name'],
    'editedAt'     => $r['created_at'],
    'title'        => $r['title'],
    'description'  => $r['description'],
    'details'      => $r['details']
  ];
}
$st->close();

echo json_encode(['entryTitle'=>$title, 'versions'=>$versions]);

// <!-- #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# -->