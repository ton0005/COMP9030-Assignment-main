<?php
header("Content-Type: application/json");
require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";
require_once "../../inc/csrf.inc.php";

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

$input = json_decode(file_get_contents('php://input'), true);

if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE'])) {
    $csrfToken = $input['csrf_token'] ?? '';
    if (!validateCSRFToken($csrfToken)) {
        http_response_code(403);
        echo json_encode([
            "success" => false,
            "error" => "Invalid or expired security token. Please refresh the page and try again."
        ]);
        exit();
    }
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'POST':
            addCategory($conn, $input);
            break;
        case 'PUT':
            updateCategory($conn, $input);
            break;
        case 'DELETE':
            deleteCategory($conn, $input);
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



function addCategory($conn, $input) {
    $name = trim($input['name'] ?? '');
    $description = trim($input['description'] ?? '');

    if (!$name) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Category name is required"]);
        return;
    }

    // Check if exists
    $statement = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM artwork_categories WHERE name = ?");
    mysqli_stmt_bind_param($statement, "s", $name);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);

    if (mysqli_fetch_assoc($result)['count'] > 0) {
        http_response_code(409);
        echo json_encode(["success" => false, "error" => "Category already exists"]);
        mysqli_stmt_close($statement);
        return;
    }
    mysqli_stmt_close($statement);

    // Get first artwork ID
    $result = mysqli_query($conn, "SELECT id FROM artworks ORDER BY id ASC LIMIT 1");
    if (!$result || mysqli_num_rows($result) === 0) {
        http_response_code(500);
        echo json_encode(["success" => false, "error" => "No artworks found. Please create an artwork first."]);
        return;
    }

    $placeholderArtworkId = mysqli_fetch_assoc($result)['id'];

    $statement = mysqli_prepare($conn, "INSERT INTO artwork_categories (artwork_id, name, description) VALUES (?, ?, ?)");
    if (!$statement) throw new Exception("Error: " . mysqli_error($conn));

    mysqli_stmt_bind_param($statement, "iss", $placeholderArtworkId, $name, $description);

    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error: " . mysqli_stmt_error($statement));
    }

    echo json_encode([
        "success" => true,
        "message" => "Category created successfully",
        "category" => [
            "id" => mysqli_insert_id($conn),
            "name" => $name,
            "description" => $description,
            "item_count" => 0
        ]
    ]);

    mysqli_stmt_close($statement);
}



function updateCategory($conn, $input) {
    $id = intval($input['id'] ?? 0);
    $name = trim($input['name'] ?? '');
    $description = trim($input['description'] ?? '');

    if (!$id || !$name) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Category ID and name are required"]);
        return;
    }

    $statement = mysqli_prepare($conn, "SELECT name FROM artwork_categories WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "i", $id);
    mysqli_stmt_execute($statement);
    $currentRow = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    mysqli_stmt_close($statement);

    if (!$currentRow) {
        http_response_code(404);
        echo json_encode(["success" => false, "error" => "Category not found"]);
        return;
    }

    $oldName = $currentRow['name'];

    // Check if new name already exists
    if ($name !== $oldName) {
        $statement = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM artwork_categories WHERE name = ?");
        mysqli_stmt_bind_param($statement, "s", $name);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);

        if (mysqli_fetch_assoc($result)['count'] > 0) {
            http_response_code(409);
            echo json_encode(["success" => false, "error" => "Category already exists"]);
            mysqli_stmt_close($statement);
            return;
        }
        mysqli_stmt_close($statement);
    }

    $statement = mysqli_prepare($conn, "UPDATE artwork_categories SET name = ?, description = ? WHERE name = ?");
    if (!$statement) throw new Exception("Error: " . mysqli_error($conn));

    mysqli_stmt_bind_param($statement, "sss", $name, $description, $oldName);

    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error: " . mysqli_stmt_error($statement));
    }

    echo json_encode([
        "success" => true,
        "message" => "Category updated successfully",
        "category" => [
            "id" => $id,
            "name" => $name,
            "description" => $description
        ]
    ]);

    mysqli_stmt_close($statement);
}



function deleteCategory($conn, $input) {
    $id = intval($input['id'] ?? 0);

    if (!$id) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Category ID is required"]);
        return;
    }

    $statement = mysqli_prepare($conn, "SELECT name FROM artwork_categories WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "i", $id);
    mysqli_stmt_execute($statement);
    $nameRow = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    mysqli_stmt_close($statement);

    if (!$nameRow) {
        http_response_code(404);
        echo json_encode(["success" => false, "error" => "Category not found"]);
        return;
    }

    $statement = mysqli_prepare($conn, "DELETE FROM artwork_categories WHERE name = ?");
    if (!$statement) throw new Exception("Error: " . mysqli_error($conn));

    mysqli_stmt_bind_param($statement, "s", $nameRow['name']);

    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error: " . mysqli_stmt_error($statement));
    }

    echo json_encode([
        "success" => true,
        "message" => "Category deleted successfully"
    ]);

    mysqli_stmt_close($statement);
}
?>