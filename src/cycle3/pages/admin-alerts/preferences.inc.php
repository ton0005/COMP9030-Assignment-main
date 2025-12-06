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
  // List current preferences for this admin
  $adminId = (int)($_SESSION['user_id'] ?? 0);
  $rows = [];
  if ($st = $conn->prepare("SELECT event_type, notify_email, notify_in_app FROM admin_alert_prefs WHERE admin_id=?")) {
    $st->bind_param('i', $adminId);
    $st->execute();
    $res = $st->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $st->close();
  }
  echo json_encode(['success' => true, 'prefs' => $rows]);
  exit;
}

if ($method === 'POST') {
  requireValidCSRFToken($_POST['csrf_token'] ?? null, false);
  $adminId = (int)($_SESSION['user_id'] ?? 0);
  $event_type    = trim((string)($_POST['event_type'] ?? ''));
  $notify_email  = isset($_POST['notify_email']) ? 1 : 0;
  $notify_in_app = isset($_POST['notify_in_app']) ? 1 : 0;
  if ($event_type === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'event_type_required']);
    exit;
  }
  if ($st = $conn->prepare("REPLACE INTO admin_alert_prefs (admin_id, event_type, notify_email, notify_in_app) VALUES (?,?,?,?)")) {
    $st->bind_param('isii', $adminId, $event_type, $notify_email, $notify_in_app);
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