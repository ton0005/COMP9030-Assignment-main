<?php
// Validates input -> INSERT into contact_messages -> flash -> redirect (PRG)
// Uses: $conn (MySQLi), validateCSRFToken(), setFlashMessage()

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../inc/dbconn.inc.php';
require_once __DIR__ . '/../../inc/csrf.inc.php';
require_once __DIR__ . '/../../inc/flash.inc.php';

function back(){ header('Location: ./contact-us.php'); exit; }
function esc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$token = $_POST['_token'] ?? '';
if (!validateCSRFToken($_POST['_token'] ?? '')) {
  setFlashMessage('error', 'Security token invalid. Please reload the page and try again.');
  back();
}


// Gather
$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$lat     = trim((string)($_POST['latitude'] ?? ''));
$lng     = trim((string)($_POST['longitude'] ?? ''));

// Server-side validation
$errors = [];
if ($name === '' || mb_strlen($name) > 80)         $errors[] = 'Name is required (max 80).';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'Valid email is required.';
if ($subject === '' || mb_strlen($subject) > 120)   $errors[] = 'Subject is required (max 120).';
if ($message === '' || mb_strlen($message) > 2000)  $errors[] = 'Message is required (max 2000).';
if ($lat !== '' && !preg_match('/^-?\\d{1,3}(?:\\.\\d+)?$/', $lat)) $errors[] = 'Latitude is invalid.';
if ($lng !== '' && !preg_match('/^-?\\d{1,3}(?:\\.\\d+)?$/', $lng)) $errors[] = 'Longitude is invalid.';

if ($errors) {
  setFlashMessage('error', implode(' ', $errors));
  back();
}

// Insert into contact_messages
$sql = "INSERT INTO contact_messages
          (name, email, subject, message, latitude, longitude, handled, created_at)
        VALUES (?, ?, ?, ?, NULLIF(?, ''), NULLIF(?, ''), 0, NOW())";

$stmt = $conn->prepare($sql);
if (!$stmt) {
  setFlashMessage('error', 'DB prepare failed: ' . $conn->error);
  back();
}
$stmt->bind_param('ssssss', $name, $email, $subject, $message, $lat, $lng);
if (!$stmt->execute()) {
  setFlashMessage('error', 'DB execute failed: ' . $stmt->error);
  $stmt->close();
  back();
}
$stmt->close();
setFlashMessage('success', 'Thanks! Your message has been received.');
back();

//  #-# START COMMENT BLOCK #-#
// AI Tool used
// isla0107's Link 2
// Provided efficiency in repetitive tasks and formatting assistance.
// #-# END COMMENT BLOCK #-# 