<?php
require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";
require_once "../../inc/csrf.inc.php";

header('Content-Type: application/json');

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true || ($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  echo json_encode(['success' => false, 'error' => 'forbidden']);
  exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
  $adminId = (int)($_SESSION['user_id'] ?? 0);
  $rows = [];
  $sql = "SELECT 
            n.id,
            n.status,
            e.type,
            e.payload_json,
            e.created_at,
            e.entity_id,
            e.actor_id,
            -- submission context
            a.title   AS sub_art_title,
            ar.name   AS sub_artist_name,
            submitter.full_name AS submitter_name,
            -- artwork.reported context
            a2.title  AS rep_art_title,
            ar2.name  AS rep_artist_name,
            reporter.full_name AS reporter_name,
            -- user.role_changed context
            target.full_name  AS target_user_name,
            actor.full_name   AS actor_name
          FROM notifications n
          JOIN events e ON e.id = n.event_id
          -- submission.* events
          LEFT JOIN submissions s ON e.entity_type = 'submission' AND s.id = e.entity_id
          LEFT JOIN artworks a ON a.id = s.artwork_id
          LEFT JOIN artists ar ON ar.id = a.artist_id
          LEFT JOIN users submitter ON submitter.id = s.submitter_id
          -- artwork.reported events
          LEFT JOIN artworks a2 ON e.entity_type = 'artwork' AND a2.id = e.entity_id
          LEFT JOIN artists ar2 ON ar2.id = a2.artist_id
          LEFT JOIN users reporter ON reporter.id = CAST(JSON_UNQUOTE(JSON_EXTRACT(e.payload_json, '$.reporter_id')) AS UNSIGNED)
          -- user.role_changed events
          LEFT JOIN users target ON e.entity_type = 'user' AND target.id = e.entity_id
          LEFT JOIN users actor ON actor.id = e.actor_id
          WHERE n.admin_id = ? AND n.channel='in_app'
          ORDER BY e.created_at DESC LIMIT 50";
  if ($st = $conn->prepare($sql)) {
    $st->bind_param('i', $adminId);
    $st->execute();
    $res = $st->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $st->close();
  }
  echo json_encode(['success' => true, 'notifications' => $rows]);
  exit;
}

if ($method === 'POST') {
  requireValidCSRFToken($_POST['csrf_token'] ?? null, false);
  $id = (int)($_POST['id'] ?? 0);
  $adminId = (int)($_SESSION['user_id'] ?? 0);
  if ($id <= 0) { http_response_code(400); echo json_encode(['success'=>false,'error'=>'bad_id']); exit; }
  if ($st = $conn->prepare("UPDATE notifications SET status='read', read_at=NOW() WHERE id=? AND admin_id=?")) {
    $st->bind_param('ii', $id, $adminId);
    $st->execute();
    $st->close();
  }
  echo json_encode(['success' => true]);
  exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'error' => 'method_not_allowed']);

//<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 1
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->