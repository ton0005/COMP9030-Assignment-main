<?php
session_start();
require_once "../../inc/dbconn.inc.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

header("Content-Type: text/html; charset=UTF-8");

// Ensure user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login/login.php");
    exit;
}

// Handle AJAX form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json");
    $response = ["success" => false, "message" => ""];

    try {
        $user_id   = $_SESSION["user_id"];
        $website   = trim($_POST["website"] ?? "");
        $instagram = trim($_POST["instagram"] ?? "");
        $twitter   = trim($_POST["twitter"] ?? "");
        $country   = trim($_POST["country"] ?? "");

        if (!$country) {
            throw new Exception("Country is required.");
        }

        // Check if user already has an artist record
        $stmt = $conn->prepare("SELECT id, request_status FROM artists WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($row['request_status'] === 'pending') {
                throw new Exception("Your artist verification request is already pending.");
            } elseif ($row['request_status'] === 'approved') {
                throw new Exception("You are already a verified artist.");
            } else {
                throw new Exception("A previous artist record already exists for your account.");
            }
        }
        $stmt->close();

        // Fetch user info for the logged-in user (not artwork artist)
        $stmt = $conn->prepare("SELECT full_name, bio FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($full_name, $bio);
        $stmt->fetch();
        $stmt->close();

        if (!$full_name) {
            throw new Exception("User data not found.");
        }

        // Create or update artist record for this user only
        $stmt = $conn->prepare("
            INSERT INTO artists (id, name, biography, website, instagram, twitter, country, request_status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->bind_param("issssss", $user_id, $full_name, $bio, $website, $instagram, $twitter, $country);
        $stmt->execute();
        $stmt->close();

        // Mark the user as having a pending artist request
        $stmt = $conn->prepare("UPDATE users SET request_artist_role = TRUE WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        $response["success"] = true;
        $response["message"] = "Your artist verification request has been submitted successfully and is pending approval.";

    } catch (Exception $e) {
        $response["message"] = $e->getMessage();
    }

    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Request Artist Verification</title>

    <!-- Global CSS -->
    <link rel="stylesheet" href="../../shared/css/variables.css" />
    <link rel="stylesheet" href="../../shared/css/reset.css" />
    <link rel="stylesheet" href="../../shared/css/typography.css" />
    <link rel="stylesheet" href="../../shared/css/utilities.css" />

    <!-- Components -->
    <link rel="stylesheet" href="../../components/navbar/navbar.css" />
    <link rel="stylesheet" href="../../components/footer/footer.css" />
    <link rel="stylesheet" href="../../components/sidebar/sidebar.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="./request-artist-verification.css" />
</head>
<body class="dashboard-page">
    <div id="navbar-placeholder"></div>
    <div id="sidebar-placeholder"></div>

    <main class="main padding">
        <h1>Request Artist Verification</h1>

        <form id="artist-verification-form" class="artwork-form" novalidate>
            <h3>Artist Information</h3>

            <div class="form-group">
                <label for="website">Website (Optional)</label>
                <input type="text" id="website" name="website" placeholder="http://example.com" />
                <small class="error-msg" id="err-website"></small>
            </div>

            <div class="form-group">
                <label for="instagram">Instagram (Optional)</label>
                <input type="text" id="instagram" name="instagram" placeholder="@username" />
                <small class="error-msg" id="err-instagram"></small>
            </div>

            <div class="form-group">
                <label for="twitter">Twitter (Optional)</label>
                <input type="text" id="twitter" name="twitter" placeholder="@username" />
                <small class="error-msg" id="err-twitter"></small>
            </div>

            <div class="form-group">
                <label for="country">Country <span class="required">*</span></label>
                <input type="text" id="country" name="country" placeholder="Your country" required />
                <small class="error-msg" id="err-country"></small>
            </div>

            <hr class="info-pages-divider">

            <div id="artist-error" class="error-msg" aria-live="polite"></div>
            <div id="artist-success" class="success-msg" aria-live="polite"></div>

            <div class="form-actions">
                <div class="form-actions-right">
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </div>
            </div>
        </form>
    </main>

    <div id="footer-placeholder"></div>

    <script type="module" src="../../shared/js/loadComponents.js"></script>
    <script type="module" src="./request-artist-verification.js"></script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Gave structure to build upon and translation of ideas into code
#-# END COMMENT BLOCK #-# -->