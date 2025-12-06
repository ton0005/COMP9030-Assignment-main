<?php

require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";
require_once "../../inc/events.inc.php";

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    http_response_code(401);
    echo json_encode(["success" => false, "error" => "Unauthorized"]);
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["success" => false, "error" => "Forbidden: Admin access required"]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            getUsers($conn);
            break;
        case 'POST':
            addUser($conn);
            break;
        case 'PUT':
            updateUser($conn);
            break;
        case 'DELETE':
            deleteUser($conn);
            break;
        default:
            http_response_code(405);
            echo json_encode(["success" => false, "error" => "Method not allowed"]);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
mysqli_close($conn);



function getUsers($conn) {
    $sql = "SELECT
        u.id,
        u.email,
        u.full_name,
        u.mobile,
        u.address,
        u.bio,
        u.avatar_url,
        u.is_admin,
        u.created_at,
        u.updated_at,
        CASE WHEN a.id IS NOT NULL THEN 'Artist' ELSE 'General Public' END as role
    FROM users u
    LEFT JOIN artists a ON u.id = a.id
    ORDER BY u.created_at DESC";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        throw new Exception("Error fetching users: " . mysqli_error($conn));
    }

    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }

    mysqli_free_result($result);
    echo json_encode(["success" => true, "users" => $users]);
}



function addUser($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $email = trim($input['email'] ?? '');
    $fullName = trim($input['full_name'] ?? '');
    $mobile = trim($input['mobile'] ?? '');
    $address = trim($input['address'] ?? '');
    $password = trim($input['password'] ?? '');
    $role = trim($input['role'] ?? 'General Public');
    $isAdmin = isset($input['is_admin']) ? (bool)$input['is_admin'] : false;

    if (!$email || !$fullName) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Email and full name are required"]);
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Invalid email format"]);
        return;
    }

    if (!$password) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Password is required"]);
        return;
    }

    $statement = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM users WHERE email = ?");
    mysqli_stmt_bind_param($statement, "s", $email);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);

    if (mysqli_fetch_assoc($result)['count'] > 0) {
        http_response_code(409);
        echo json_encode(["success" => false, "error" => "User with this email already exists"]);
        mysqli_stmt_close($statement);
        return;
    }
    mysqli_stmt_close($statement);

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $statement = mysqli_prepare($conn, "INSERT INTO users (email, password_hash, full_name, mobile, address, is_admin) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$statement) throw new Exception("Error: " . mysqli_error($conn));

    mysqli_stmt_bind_param($statement, "sssssi", $email, $passwordHash, $fullName, $mobile, $address, $isAdmin);

    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error: " . mysqli_stmt_error($statement));
    }

    $userId = mysqli_insert_id($conn);
    mysqli_stmt_close($statement);

    // If role is Artist, insert into artists table
    if ($role === 'Artist') {
        $statement = mysqli_prepare($conn, "INSERT INTO artists (id, name) VALUES (?, ?)");
        if (!$statement) throw new Exception("Error: " . mysqli_error($conn));

        mysqli_stmt_bind_param($statement, "is", $userId, $fullName);

        if (!mysqli_stmt_execute($statement)) {
            throw new Exception("Error: " . mysqli_stmt_error($statement));
        }
        mysqli_stmt_close($statement);
    }

    echo json_encode([
        "success" => true,
        "message" => "User created successfully",
        "user" => [
            "id" => $userId,
            "email" => $email,
            "full_name" => $fullName,
            "mobile" => $mobile,
            "address" => $address,
            "role" => $role,
            "is_admin" => $isAdmin
        ]
    ]);
}



function updateUser($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = intval($input['id'] ?? 0);
    $email = trim($input['email'] ?? '');
    $fullName = trim($input['full_name'] ?? '');
    $mobile = trim($input['mobile'] ?? '');
    $address = trim($input['address'] ?? '');
    $role = trim($input['role'] ?? 'General Public');
    $isAdmin = isset($input['is_admin']) ? (bool)$input['is_admin'] : false;

    if (!$id || !$email || !$fullName) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "User ID, email, and full name are required"]);
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Invalid email format"]);
        return;
    }

    // Check if user exists
    $statement = mysqli_prepare($conn, "SELECT email, is_admin FROM users WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "i", $id);
    mysqli_stmt_execute($statement);
    $currentRow = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    mysqli_stmt_close($statement);

    if (!$currentRow) {
        http_response_code(404);
        echo json_encode(["success" => false, "error" => "User not found"]);
        return;
    }

    $oldEmail = $currentRow['email'];
    $oldIsAdmin = (bool)($currentRow['is_admin'] ?? false);

    // Check if new email already exists
    if ($email !== $oldEmail) {
        $statement = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM users WHERE email = ? AND id != ?");
        mysqli_stmt_bind_param($statement, "si", $email, $id);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);

        if (mysqli_fetch_assoc($result)['count'] > 0) {
            http_response_code(409);
            echo json_encode(["success" => false, "error" => "Email already in use by another user"]);
            mysqli_stmt_close($statement);
            return;
        }
        mysqli_stmt_close($statement);
    }

    // Capture pre-update role state
    $wasArtist = mysqli_num_rows(mysqli_query($conn, "SELECT 1 FROM artists WHERE id = $id")) > 0;

    // Update user
    $statement = mysqli_prepare($conn, "UPDATE users SET email = ?, full_name = ?, mobile = ?, address = ?, is_admin = ? WHERE id = ?");
    if (!$statement) throw new Exception("Error: " . mysqli_error($conn));

    mysqli_stmt_bind_param($statement, "ssssii", $email, $fullName, $mobile, $address, $isAdmin, $id);

    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error: " . mysqli_stmt_error($statement));
    }
    mysqli_stmt_close($statement);

    $isCurrentlyArtist = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM artists WHERE id = $id")) > 0;

    if ($role === 'Artist' && !$isCurrentlyArtist) {
        $statement = mysqli_prepare($conn, "INSERT INTO artists (id, name) VALUES (?, ?)");
        mysqli_stmt_bind_param($statement, "is", $id, $fullName);
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    } elseif ($role !== 'Artist' && $isCurrentlyArtist) {
        // Check if artist has artworks
        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM artworks WHERE artist_id = $id");
        $artworkCount = mysqli_fetch_assoc($result)['count'];

        if ($artworkCount > 0) {
            http_response_code(400);
            echo json_encode(["success" => false, "error" => "Cannot demote artist with existing artworks"]);
            return;
        }

        $statement = mysqli_prepare($conn, "DELETE FROM artists WHERE id = ?");
        mysqli_stmt_bind_param($statement, "i", $id);
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    }

    // Emit role change event if applicable
    try {
        $nowArtist = ($role === 'Artist');
    $roleChanged = ($nowArtist !== $wasArtist) || ((bool)$isAdmin !== $oldIsAdmin);
        if ($roleChanged) {
            $actor = [
                'user_id' => (int)($_SESSION['user_id'] ?? 0),
                'full_name' => (string)($_SESSION['full_name'] ?? 'Admin'),
            ];
            $payload = [
                'new_role' => $role,
                'is_admin' => (bool)$isAdmin
            ];
            $evtId = record_event($conn, 'user.role_changed', $actor, 'user', (int)$id, $payload);
            if ($evtId > 0) {
                enqueue_alerts_for_event($conn, $evtId, 'user.role_changed');
                send_email_notifications_for_event($conn, $evtId);
            }
        }
    } catch (Throwable $e) { /* ignore */ }

    echo json_encode([
        "success" => true,
        "message" => "User updated successfully",
        "user" => [
            "id" => $id,
            "email" => $email,
            "full_name" => $fullName,
            "mobile" => $mobile,
            "address" => $address,
            "role" => $role,
            "is_admin" => $isAdmin
        ]
    ]);
}



function deleteUser($conn) {
    $id = 0;
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
    } else {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = intval($input['id'] ?? 0);
    }

    if (!$id) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "User ID is required"]);
        return;
    }

    $statement = mysqli_prepare($conn, "SELECT id FROM users WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "i", $id);
    mysqli_stmt_execute($statement);
    $userRow = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    mysqli_stmt_close($statement);

    if (!$userRow) {
        http_response_code(404);
        echo json_encode(["success" => false, "error" => "User not found"]);
        return;
    }

    // Abort deleting logged-in admin user
    if (isset($_SESSION['userId']) && $id === $_SESSION['userId']) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Cannot delete your own account"]);
        return;
    }

    // If user has artwork abort deletion
    $isArtist = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM artists WHERE id = $id")) > 0;
    if ($isArtist) {
        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM artworks WHERE artist_id = $id");
        $artworkCount = mysqli_fetch_assoc($result)['count'] ?? 0;
        if ($artworkCount > 0) {
            http_response_code(400);
            echo json_encode(["success" => false, "error" => "Cannot delete artist with existing artworks"]);
            return;
        }
    }

    $statement = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    if (!$statement) throw new Exception("Error: " . mysqli_error($conn));
    mysqli_stmt_bind_param($statement, "i", $id);
    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error: " . mysqli_stmt_error($statement));
    }
    echo json_encode([
        "success" => true,
        "message" => "User deleted successfully"
    ]);
    mysqli_stmt_close($statement);
}
?>