<?php
header("Content-Type: application/json");
ob_start(); // prevent stray output

require_once "../../inc/dbconn.inc.php";
require_once "../../inc/url.inc.php";
session_start();

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    ob_clean();
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch submissions for the logged-in user
    $sql = "
        SELECT
            s.id AS id,
            a.title AS title,
            u.full_name AS artist,
            a.type AS type,
            s.submission_status AS submission,
            s.approval_status AS status,
            DATE_FORMAT(s.date_submitted, '%Y-%m-%d') AS date,
            COALESCE(
                (SELECT ai.url
                 FROM artwork_images ai
                 WHERE ai.artwork_id = a.id
                 ORDER BY ai.sort_order ASC, ai.id ASC
                 LIMIT 1),
                'shared/assets/logo.webp'
            ) AS image
        FROM submissions s
        JOIN artworks a ON s.artwork_id = a.id
        LEFT JOIN users u ON a.artist_id = u.id
        WHERE s.submitter_id = ?
        ORDER BY s.date_submitted DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $rows = [];
    $seen = [];

    while ($row = $result->fetch_assoc()) {
        // Normalize image path
        if (!empty($row['image'])) {
            $row['image'] = normalize_image_url($row['image']);
        } else {
            $row['image'] = normalize_image_url('shared/assets/logo.webp');
        }

        if (!isset($seen[$row['id']])) {
            $seen[$row['id']] = $row;
        }
    }

    ob_clean(); // clear any stray whitespace or errors
    echo json_encode(array_values($seen));

} catch (Exception $e) {
    http_response_code(500);
    ob_clean();
    echo json_encode(["error" => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}

/*
#-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Gave structure to build upon and translation of ideas into code
#-# END COMMENT BLOCK #-#
*/
