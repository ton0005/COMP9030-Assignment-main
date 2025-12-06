<?php
header("Content-Type: application/json");
session_start(); 
require_once "../../inc/dbconn.inc.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$ROOT = dirname(__DIR__, 2);

$method = $_SERVER['REQUEST_METHOD'];

/* ============================================================
   GET → Fetch submission for editing
   ============================================================ */
if ($method === 'GET') {
    $id = intval($_GET['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(["error" => "Invalid ID"]);
        exit;
    }

    $sql = "
        SELECT 
            s.id AS submission_id,
            a.id AS artwork_id,
            a.title,
            a.description,
            a.type,
            ar.name AS artist_name,
            a.artist_id,
            a.location,
            a.location_notes,
            a.condition_notes,
            a.latitude,
            a.longitude,
            a.sensitivity_level,
            s.submission_status,
            s.approval_status,
            s.date_submitted,
            (
                SELECT description
                FROM artwork_categories
                WHERE artwork_id = a.id AND name = 'Art Period'
                LIMIT 1
            ) AS art_period,
            (
                SELECT GROUP_CONCAT(url SEPARATOR ',')
                FROM artwork_images
                WHERE artwork_id = a.id
            ) AS image_urls
        FROM submissions s
        JOIN artworks a ON s.artwork_id = a.id
        JOIN artists ar ON a.artist_id = ar.id
        WHERE s.id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    if (!$row) {
        echo json_encode([]);
        exit;
    }

    // ✅ Add current logged-in user's name (from session)
    $row['current_user_name'] = $_SESSION['full_name'] ?? null;

    $row['images'] = $row['image_urls'] ? explode(",", $row['image_urls']) : [];
    unset($row['image_urls']);
    echo json_encode($row);
    exit;
}

/* ============================================================
   POST → Create or update submission
   ============================================================ */
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $submitter_id = $_SESSION['user_id'] ?? null;
    if (!$submitter_id) {
        echo json_encode(["success" => false, "error" => "User not logged in"]);
        exit;
    }

    if (!$data) {
        echo json_encode(["success" => false, "error" => "Invalid JSON input"]);
        exit;
    }

    // Map JS → DB fields
    $id                 = intval($data['submission_id'] ?? 0);
    $title              = trim($data['title'] ?? '');
    $description        = trim($data['description'] ?? '');
    $type               = trim($data['art_type'] ?? '');
    $art_period         = trim($data['art_period'] ?? '');
    $artist_name        = trim($data['artist_name'] ?? '');
    $location           = trim($data['location'] ?? '');
    $location_notes     = trim($data['location_notes'] ?? '');
    $condition_notes    = trim($data['condition_notes'] ?? '');
    $latitude           = is_numeric($data['latitude']) ? (float)$data['latitude'] : null;
    $longitude          = is_numeric($data['longitude']) ? (float)$data['longitude'] : null;
    $status             = $data['submission'] ?? 'Draft';
    $approval_status    = ($status === 'Submitted') ? 'Pending' : null;
    $images             = is_array($data['images'] ?? []) ? $data['images'] : [];

    // ✅ Handle Sensitivity Level
    $allowedLevels = ['level-1','level-2','level-3','level-4'];
    $sensitivity_level = in_array($data['sensitivity_level'] ?? '', $allowedLevels)
                        ? $data['sensitivity_level']
                        : 'level-2'; // fallback default

    mysqli_begin_transaction($conn);

    try {
        // 1️⃣ Resolve artist_id (create artist if needed)
        // 1️⃣ Resolve artist_id (use logged-in artist if available)
        $artist_id = null;

        // Case 1: Logged-in user *is* an artist
        if (!empty($_SESSION['role']) && $_SESSION['role'] === 'artist') {
            $artist_id = $_SESSION['user_id'];

        // Case 2: Regular user credits an artist/community by name
        } elseif (!empty($artist_name)) {
            $stmt = $conn->prepare("SELECT id FROM artists WHERE name = ? LIMIT 1");
            $stmt->bind_param("s", $artist_name);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $artist_id = $row['id'];
            } else {
                // Create temporary user+artist entry for credited name
                $email = strtolower(str_replace(' ', '_', $artist_name)) . '@temp.local';
                $stmtUser = $conn->prepare("
                    INSERT INTO users (email, password_hash, full_name, is_admin)
                    VALUES (?, '', ?, 0)
                ");
                $stmtUser->bind_param("ss", $email, $artist_name);
                $stmtUser->execute();
                $user_id = $conn->insert_id;

                $stmtArtist = $conn->prepare("
                    INSERT INTO artists (id, name) VALUES (?, ?)
                ");
                $stmtArtist->bind_param("is", $user_id, $artist_name);
                $stmtArtist->execute();

                $artist_id = $user_id;
            }
        }

        // Safety fallback — if still null, default to submitter
        if ($artist_id === null) {
            $artist_id = $submitter_id;
        }


        // 2️⃣ Update or create artwork + submission
        if ($id > 0) {
            // UPDATE existing artwork
            $sql = "
                UPDATE artworks a
                JOIN submissions s ON a.id = s.artwork_id
                SET 
                    a.title = ?, a.description = ?, a.type = ?, a.artist_id = ?,
                    a.location = ?, a.condition_notes = ?, a.latitude = ?, a.longitude = ?, a.location_notes = ?,
                    a.sensitivity_level = ?,
                    s.submission_status = ?, s.approval_status = ?
                WHERE s.id = ?
            ";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "sssissddssssi",
                $title, $description, $type, $artist_id,
                $location, $condition_notes, $latitude, $longitude, $location_notes,
                $sensitivity_level,
                $status, $approval_status, $id
            );
            $stmt->execute();

           // Fetch artwork_id for this submission
            $artwork_id = (int)$conn->query("SELECT artwork_id FROM submissions WHERE id = ".(int)$id)->fetch_assoc()['artwork_id'];

            // --- AUDIT: snapshot only if this artwork is Approved ---
            $isApproved = false;
            if ($st = $conn->prepare("SELECT approval_status FROM submissions WHERE artwork_id=?")) {
                $st->bind_param('i', $artwork_id);
                $st->execute();
                $st->bind_result($statusCur);
                $st->fetch();
                $st->close();
                $isApproved = (strcasecmp($statusCur, 'Approved') === 0);
            }

            if ($isApproved) {
                require_once $ROOT . '/inc/audit_versions.inc.php';
                $who = [
                  'user_id'   => (int)($_SESSION['user_id'] ?? 0),
                  'full_name' => (string)($_SESSION['full_name'] ?? 'User'),
                ];
                snapshot_artwork_text($conn, (int)$artwork_id, $who, 'edit'); // vN+1
            }

        } else {
            // (optional debug) log image lengths
            foreach ($images as $url) {
                error_log("Image length: " . strlen($url));
            }


            // INSERT new artwork
            $stmt = $conn->prepare("
                INSERT INTO artworks 
                (title, description, type, artist_id, location, condition_notes, latitude, longitude, location_notes, sensitivity_level)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "sssissddss",
                $title, $description, $type, $artist_id,
                $location, $condition_notes, $latitude, $longitude, $location_notes,
                $sensitivity_level
            );
            $stmt->execute();
            $artwork_id = $conn->insert_id;

            $stmt2 = $conn->prepare("
                INSERT INTO submissions (submitter_id, artwork_id, submission_status, approval_status)
                VALUES (?, ?, ?, ?)
            ");
            $stmt2->bind_param("iiss", $submitter_id, $artwork_id, $status, $approval_status);

            $stmt2->execute();
            $id = $conn->insert_id;
        }

        // 3️⃣ Handle categories & images
        $conn->query("DELETE FROM artwork_categories WHERE artwork_id = $artwork_id AND name = 'Art Period'");
        if (!empty($art_period)) {
            $stmtCat = $conn->prepare("
                INSERT INTO artwork_categories (artwork_id, name, description)
                VALUES (?, 'Art Period', ?)
            ");
            $stmtCat->bind_param("is", $artwork_id, $art_period);
            $stmtCat->execute();
        }

        if (!empty($images)) {
            $conn->query("DELETE FROM artwork_images WHERE artwork_id = $artwork_id");
            foreach ($images as $url) {
                $stmtImg = $conn->prepare("INSERT INTO artwork_images (artwork_id, url) VALUES (?, ?)");
                $stmtImg->bind_param("is", $artwork_id, $url);
                $stmtImg->execute();
            }
        }


        mysqli_commit($conn);
        $is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

        echo json_encode([
            "success" => true,
            "submission_id" => $id,
            "is_admin" => $is_admin
        ]);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
    exit;
}

/* ============================================================
   DELETE → Delete submission and linked artwork
   ============================================================ */
if ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $data);
    $id = intval($data['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(["error" => "No valid ID provided"]);
        exit;
    }

    $stmt = $conn->prepare("
        DELETE a, s FROM artworks a
        JOIN submissions s ON a.id = s.artwork_id
        WHERE s.id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode(["success" => true]);
    exit;
}

echo json_encode(["error" => "Unsupported request method"]);

// #-# START COMMENT BLOCK #-#
// AI Tool used
// dima0050's Link 3
// Gave structure to build upon and translation of ideas into code
// #-# END COMMENT BLOCK #-#