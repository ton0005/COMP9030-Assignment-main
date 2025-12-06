<?php

require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";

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
            getSubmissions($conn);
            break;
        case 'POST':
            addSubmission($conn);
            break;
        case 'PUT':
            updateSubmission($conn);
            break;
        case 'DELETE':
            deleteSubmission($conn);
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

function getSubmissions($conn) {
    $sql = "SELECT
        s.id as submission_id,
        s.artwork_id,
        s.submission_status,
        s.approval_status,
        s.date_submitted,
        u.id as user_id,
        u.email,
        u.full_name,
        u.mobile,
        u.address,
        u.bio,
        u.avatar_url,
        u.is_admin,
        u.created_at as user_created_at,
        CASE WHEN a.id IS NOT NULL THEN 'Artist' ELSE 'General Public' END as role
    FROM submissions s
    INNER JOIN users u ON s.submitter_id = u.id
    LEFT JOIN artists a ON u.id = a.id
    ORDER BY s.date_submitted DESC";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        throw new Exception("Error fetching submissions: " . mysqli_error($conn));
    }

    $submissions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $row['submission_id'] = (int)$row['submission_id'];
        $row['artwork_id'] = (int)$row['artwork_id'];
        $row['user_id'] = (int)$row['user_id'];
        $row['is_admin'] = (int)$row['is_admin'];
        $submissions[] = $row;
    }

    mysqli_free_result($result);
    echo json_encode(["success" => true, "submissions" => $submissions]);
}

function updateSubmission($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $submissionIds = $input['submission_ids'] ?? [];
    $action = trim($input['action'] ?? '');

    if (empty($submissionIds) || !is_array($submissionIds)) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Error: array is null"]);
        return;
    }

    if (!in_array($action, ['accept', 'reject'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Error: Invalid action"]);
        return;
    }

    $approvalStatus = $action === 'accept' ? 'Approved' : 'Rejected';

    $updates = 0;
    $failed = [];

    foreach ($submissionIds as $submissionId) {
        $id = intval($submissionId);

        if ($id <= 0) {
            $failed[] = $submissionId;
            continue;
        }

        $statement = mysqli_prepare($conn, "SELECT id FROM submissions WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($statement, "i", $id);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);
        $exist = mysqli_fetch_assoc($result);
        mysqli_stmt_close($statement);

        if (!$exist) {
            $failed[] = $id;
            continue;
        }

        $statement2 = mysqli_prepare($conn, "UPDATE submissions SET approval_status = ? WHERE id = ?");
        if (!$statement2) {
            $failed[] = $id;
            continue;
        }

        mysqli_stmt_bind_param($statement2, "si", $approvalStatus, $id);

        if (mysqli_stmt_execute($statement2)) {
            $updates++;
        } else {
            $failed[] = $id;
        }

        mysqli_stmt_close($statement2);
    }

    $response = [
        "success" => $updates > 0,
        "message" => "$updates submission(s) {$action}ed successfully",
        "updated_count" => $updates,
        "total_requested" => count($submissionIds)
    ];

    if (!empty($failed)) {
        $response["failed_ids"] = $failed;
        $response["message"] .= ". " . count($failed) . " submission(s) failed to update.";
    }

    if ($updates === 0) {
        http_response_code(400);
        $response["error"] = "Error";
    }

    echo json_encode($response);
}

function addSubmission($conn) {
    if (!$conn) return;
    http_response_code(501);
    echo json_encode(["success" => false, "error" => "Error"]);
}

function deleteSubmission($conn) {
    $submissionIds = [];

    if (isset($_GET['id'])) {
        $submissionIds = [intval($_GET['id'])];
    } else {
        $input = json_decode(file_get_contents('php://input'), true);
        $submissionIds = $input['submission_ids'] ?? [];
    }

    if (empty($submissionIds) || !is_array($submissionIds)) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Error: array is null"]);
        return;
    }

    $deleted = 0;
    $failed = [];

    foreach ($submissionIds as $submissionId) {
        $id = intval($submissionId);

        if ($id <= 0) {
            $failed[] = $submissionId;
            continue;
        }

        $statement = mysqli_prepare($conn, "SELECT id FROM submissions WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($statement, "i", $id);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);
        $exist = mysqli_fetch_assoc($result);
        mysqli_stmt_close($statement);

        if (!$exist) {
            $failed[] = $id;
            continue;
        }

        $statement2 = mysqli_prepare($conn, "DELETE FROM submissions WHERE id = ?");
        if (!$statement2) {
            $failed[] = $id;
            continue;
        }

        mysqli_stmt_bind_param($statement2, "i", $id);

        if (mysqli_stmt_execute($statement2)) {
            $deleted++;
        } else {
            $failed[] = $id;
        }

        mysqli_stmt_close($statement2);
    }

    $response = [
        "success" => $deleted > 0,
        "message" => "$deleted submission(s) deleted successfully",
        "deleted_count" => $deleted,
        "total_requested" => count($submissionIds)
    ];

    if (!empty($failed)) {
        $response["failed_ids"] = $failed;
        $response["message"] .= ". " . count($failed) . " submission(s) failed to delete.";
    }

    if ($deleted === 0) {
        http_response_code(400);
        $response["error"] = "Error";
    }

    echo json_encode($response);
}
?>