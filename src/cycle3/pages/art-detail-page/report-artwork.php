<?php
header('Content-Type: application/json');

require_once '../../inc/session.inc.php';
require_once '../../inc/dbconn.inc.php';
require_once '../../inc/csrf.inc.php';
require_once '../../inc/events.inc.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true || empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Authentication required']);
    exit;
}

requireValidCSRFToken($_POST['csrf_token'] ?? null, true);

$userId = (int)($_SESSION['user_id'] ?? 0);
$artworkId = isset($_POST['artwork_id']) ? (int)$_POST['artwork_id'] : 0;
$reason = isset($_POST['reason']) ? strtolower(trim((string)$_POST['reason'])) : '';
$description = isset($_POST['description']) ? trim((string)$_POST['description']) : '';

// Validate inputs
$allowedReasons = ['inappropriate','copyright_violation','spam','other'];
if ($artworkId <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Invalid artwork.']);
    exit;
}
if (!in_array($reason, $allowedReasons, true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please select a valid reason.']);
    exit;
}
if ($reason === 'other' && $description === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Description is required for Other.']);
    exit;
}

// Ensure artwork exists
if ($stmt = mysqli_prepare($conn, 'SELECT id FROM artworks WHERE id = ? LIMIT 1')) {
    mysqli_stmt_bind_param($stmt, 'i', $artworkId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) === 0) {
        mysqli_stmt_close($stmt);
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Artwork not found.']);
        exit;
    }
    mysqli_stmt_close($stmt);
}

// Insert report; rely on unique constraint to avoid duplicates
try {
    if ($stmt = mysqli_prepare($conn, 'INSERT INTO artwork_reports (artwork_id, reporter_id, reason, description) VALUES (?, ?, ?, ?)')) {
        mysqli_stmt_bind_param($stmt, 'iiss', $artworkId, $userId, $reason, $description);
        if (!mysqli_stmt_execute($stmt)) {
            $errno = mysqli_errno($conn);
            $err = mysqli_error($conn);
            mysqli_stmt_close($stmt);
            if ($errno === 1062) { // duplicate key
                http_response_code(409);
                echo json_encode(['success' => false, 'error' => 'You have already reported this artwork.']);
                exit;
            }
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Could not submit report.']);
            exit;
        }
        mysqli_stmt_close($stmt);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Unexpected server error.']);
    exit;
}

// Optionally regenerate CSRF token after sensitive action
regenerateCSRFToken();

// Emit event + alerts (best-effort; do not fail the main flow if this fails)
try {
    $who = [
        'user_id' => (int)($_SESSION['user_id'] ?? 0),
        'full_name' => (string)($_SESSION['full_name'] ?? ''),
    ];
    $payload = [
        'reason' => $reason,
        'description' => $description,
    ];
    $evtId = record_event($conn, 'artwork.reported', $who, 'artwork', (int)$artworkId, $payload);
    if ($evtId > 0) {
        enqueue_alerts_for_event($conn, $evtId, 'artwork.reported');
        // Optional: fire-and-forget attempt to send emails now
        send_email_notifications_for_event($conn, $evtId);
    }
} catch (Throwable $e) {
    // ignore
}

echo json_encode(['success' => true, 'message' => 'Report submitted']);
exit;

//<!-- #-# START COMMENT BLOCK #-#
//AI Tool used
//ton0005's Link 4
//Gave structure to build upon and translation of ideas into code
//#-# END COMMENT BLOCK #-# -->