<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$ROOT = dirname(__DIR__, 2);
require_once $ROOT . '/inc/dbconn.inc.php';
require_once $ROOT . '/inc/csrf.inc.php';
require_once $ROOT . '/inc/flash.inc.php';

function go_view(){ header('Location: /cycle3/pages/artist-profile/profile-view.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method Not Allowed'); }
if (!validateCSRFToken($_POST['csrf_token'] ?? null)) {
  setFlashMessage('error','Security token invalid. Please try again.'); go_view();
}

$uid = (int)($_SESSION['user_id'] ?? $_SESSION['uid'] ?? 0);
if ($uid <= 0) { header('Location: /cycle3/index.php'); exit; }

$full_name = trim((string)($_POST['full_name'] ?? ''));
$bio       = trim((string)($_POST['bio'] ?? ''));
$mobile    = trim((string)($_POST['mobile'] ?? ''));
$address   = trim((string)($_POST['address'] ?? ''));
$removeReq = ($_POST['remove_avatar'] ?? '0') === '1';

$errors = [];
if ($full_name === '' || mb_strlen($full_name) > 120) $errors[] = 'Full name is required (max 120).';
if (mb_strlen($bio) > 1000) $errors[] = 'Bio too long (max 1000).';
if (mb_strlen($mobile) > 20) $errors[] = 'Mobile too long (max 20).';
if ($errors) { setFlashMessage('error', implode(' ', $errors)); go_view(); }

$avatarRel = null; $clear = false;

if (!empty($_FILES['avatar']['name']) && is_uploaded_file($_FILES['avatar']['tmp_name'])) {
  $ok = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp'];
  $mime = @mime_content_type($_FILES['avatar']['tmp_name']);
  if (!isset($ok[$mime])) { setFlashMessage('error','Avatar must be JPG/PNG/WEBP.'); go_view(); }
  if ($_FILES['avatar']['size'] > 2*1024*1024) { setFlashMessage('error','Avatar max 2MB.'); go_view(); }

  $dir = $ROOT . '/assets/uploads/avatars';
  if (!is_dir($dir)) @mkdir($dir, 0775, true);
  $name = 'u'.$uid.'_'.time().$ok[$mime];
  if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $dir.'/'.$name)) {
    setFlashMessage('error','Could not save avatar.'); go_view();
  }
  $avatarRel = '/cycle3/assets/uploads/avatars/'.$name;
} elseif ($removeReq) {
  $clear = true;
}

// UPDATE users (now includes mobile, address)
if ($avatarRel !== null) {
  $sql = "UPDATE users SET full_name=?, bio=?, mobile=?, address=?, avatar_url=?, updated_at=NOW() WHERE id=?";
  $stmt = $conn->prepare($sql);
  if (!$stmt) { setFlashMessage('error','DB error (prepare): '.$conn->error); go_view(); }
  $stmt->bind_param('sssssi', $full_name, $bio, $mobile, $address, $avatarRel, $uid);
} elseif ($clear) {
  $sql = "UPDATE users SET full_name=?, bio=?, mobile=?, address=?, avatar_url=NULL, updated_at=NOW() WHERE id=?";
  $stmt = $conn->prepare($sql);
  if (!$stmt) { setFlashMessage('error','DB error (prepare): '.$conn->error); go_view(); }
  $stmt->bind_param('ssssi', $full_name, $bio, $mobile, $address, $uid);
} else {
  $sql = "UPDATE users SET full_name=?, bio=?, mobile=?, address=?, updated_at=NOW() WHERE id=?";
  $stmt = $conn->prepare($sql);
  if (!$stmt) { setFlashMessage('error','DB error (prepare): '.$conn->error); go_view(); }
  $stmt->bind_param('ssssi', $full_name, $bio, $mobile, $address, $uid);
}

if (!$stmt->execute()) {
  setFlashMessage('error','DB error (execute): '.$stmt->error);
  $stmt->close(); go_view();
}
$stmt->close();

setFlashMessage('success','Profile updated.');
go_view();


//  #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# 