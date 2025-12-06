<?php
header("Content-Type: application/json");
require_once "../../inc/dbconn.inc.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$response = ["success" => false, "message" => ""];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = trim($_POST['password'] ?? '');
    $is_artist = isset($_POST['is_artist']) ? intval($_POST['is_artist']) : 0;
    $bio       = trim($_POST['bio'] ?? '');

    if (!$full_name || !$email || !$password) {
        throw new Exception("Missing required fields.");
    }

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        throw new Exception("Email already registered.");
    }
    $stmt->close();

    // Insert user
    $password_hash = hash('sha256', $password);
    $stmt = $conn->prepare("INSERT INTO users (email, password_hash, full_name, bio) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $email, $password_hash, $full_name, $bio);
    $stmt->execute();
    $user_id = $conn->insert_id;
    $stmt->close();

    // Insert artist info if requested
    if ($is_artist) {
        $website   = trim($_POST['website'] ?? null);
        $instagram = trim($_POST['instagram'] ?? null);
        $twitter   = trim($_POST['twitter'] ?? null);
        $country   = trim($_POST['country'] ?? null);

        $stmt = $conn->prepare("INSERT INTO artists (id, name, biography, website, instagram, twitter, country) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $user_id, $full_name, $bio, $website, $instagram, $twitter, $country);
        $stmt->execute();
        $stmt->close();
    }

    $response["success"] = true;
    $response["message"] = "Registration successful.";

} catch (Exception $e) {
    $response["message"] = $e->getMessage();
}

echo json_encode($response);
exit;

// #-# START COMMENT BLOCK #-#
// AI Tool used
// dima0050's Link 3
// Gave structure to build upon and translation of ideas into code
// #-# END COMMENT BLOCK #-#