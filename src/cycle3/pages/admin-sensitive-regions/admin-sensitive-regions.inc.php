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
            getRegions($conn);
            break;
        case 'POST':
            addRegion($conn);
            break;
        case 'PUT':
            updateRegion($conn);
            break;
        case 'DELETE':
            deleteRegion($conn);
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

function getLatLong($shape, $latitude, $longitude, $radius, $polygon) {
    switch ($shape) {
        case 'polygon':
            return ['polygon' => $polygon ?? []];
        case 'circle':
            return [
                'latitude' => $latitude !== null ? (float)$latitude : null,
                'longitude' => $longitude !== null ? (float)$longitude : null,
                'radius' => $radius !== null ? (float)$radius : null
            ];
        default: // point
            return [
                'latitude' => $latitude !== null ? (float)$latitude : null,
                'longitude' => $longitude !== null ? (float)$longitude : null
            ];
    }
}

function getRegions($conn) {
    $sql = "SELECT
        id,
        name,
        type,
        description,
        geometry_type,
        latitude,
        longitude,
        radius_km,
        polygon_geojson,
        sensitivity,
        auto_apply,
        override_allowed,
        active,
        affected_artworks,
        added_date
    FROM sensitive_regions
    ORDER BY added_date DESC, id DESC";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        throw new Exception("Error: " . mysqli_error($conn));
    }

    $regions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $polygon = null;
        if ($row['polygon_geojson'] !== null) {
            $polygon = json_decode($row['polygon_geojson'], true);
        }

        $regions[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'type' => $row['type'],
            'description' => $row['description'],
            'geometryType' => $row['geometry_type'],
            'coordinates' => getLatLong(
                $row['geometry_type'],
                $row['latitude'],
                $row['longitude'],
                $row['radius_km'],
                $polygon
            ),
            'sensitivityLevel' => $row['sensitivity'],
            'autoApply' => (bool)(int)$row['auto_apply'],
            'overrideAllowed' => (bool)(int)$row['override_allowed'],
            'active' => (bool)(int)$row['active'],
            'affectedArtworks' => (int)$row['affected_artworks'],
            'addedDate' => $row['added_date']
        ];
    }

    mysqli_free_result($result);
    echo json_encode(["success" => true, "regions" => $regions]);
}

function addRegion($conn) {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];

    $required = ['name', 'type', 'geometry_type', 'sensitivity'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Missing required field: $field"]);
            return;
        }
    }

    $name = trim($data['name']);
    $type = trim($data['type']);
    $description = trim($data['description'] ?? '');
    $geometry_type = trim($data['geometry_type']);
    $latitude = $data['latitude'] ?? null;
    $longitude = $data['longitude'] ?? null;
    $radius_km = $data['radius_km'] ?? null;
    $polygon = $data['polygon'] ?? null;
    $sensitivity = trim($data['sensitivity']);
    $auto_apply = !empty($data['auto_apply']) ? 1 : 0;
    $override_allowed = !empty($data['override_allowed']) ? 1 : 0;
    $active = isset($data['active']) ? (int)(bool)$data['active'] : 1;
    $affected_artworks = (int)($data['affected_artworks'] ?? 0);
    $added_date = !empty($data['added_date']) ? $data['added_date'] : date('Y-m-d');

    // -------------   validations START   -------------
    if (!in_array($type, ['sacred-site', 'cultural-boundary', 'restricted-area', 'indigenous-land', 'ceremonial-ground', 'other'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid region type']);
        return;
    }

    if (!in_array($geometry_type, ['point', 'circle', 'polygon'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid geometry type']);
        return;
    }

    if (!in_array($sensitivity, ['level-1', 'level-2', 'level-3', 'level-4'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid sensitivity level']);
        return;
    }

    if (($geometry_type === 'point' || $geometry_type === 'circle') && ($latitude === null || $longitude === null)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Latitude and longitude required']);
        return;
    }

    if ($geometry_type === 'polygon' && $polygon === null) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Polygon data required']);
        return;
    }
    // -------------   validations END   -------------


    $statement = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM sensitive_regions WHERE name = ?");
    mysqli_stmt_bind_param($statement, "s", $name);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);

    if (mysqli_fetch_assoc($result)['count'] > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'error' => 'Region already exists']);
        mysqli_stmt_close($statement);
        return;
    }
    mysqli_stmt_close($statement);

    $polygon_json = isset($polygon) ? json_encode($polygon) : null;

    $sql = "INSERT INTO sensitive_regions (
        name, type, description, geometry_type, latitude, longitude,
        radius_km, polygon_geojson, sensitivity, auto_apply,
        override_allowed, active, affected_artworks, added_date
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $statement = mysqli_prepare($conn, $sql);
    if (!$statement) {
        throw new Exception("Error preparing statement: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $statement,
        "ssssdddssiiiis",
        $name,
        $type,
        $description,
        $geometry_type,
        $latitude,
        $longitude,
        $radius_km,
        $polygon_json,
        $sensitivity,
        $auto_apply,
        $override_allowed,
        $active,
        $affected_artworks,
        $added_date
    );

    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error executing statement: " . mysqli_stmt_error($statement));
    }

    $newId = (int)mysqli_insert_id($conn);
    mysqli_stmt_close($statement);

    $response = [
        'id' => $newId,
        'name' => $name,
        'type' => $type,
        'description' => $description,
        'geometryType' => $geometry_type,
        'coordinates' => getLatLong($geometry_type, $latitude, $longitude, $radius_km, $polygon),
        'sensitivityLevel' => $sensitivity,
        'autoApply' => (bool)$auto_apply,
        'overrideAllowed' => (bool)$override_allowed,
        'active' => (bool)$active,
        'affectedArtworks' => $affected_artworks,
        'addedDate' => $added_date
    ];

    echo json_encode($response);
}

function updateRegion($conn) {
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['region_ids']) && is_array($input['region_ids'])) {
        onUpdateRegions($conn, $input);
        return;
    }

    $id = intval($input['id'] ?? 0);
    $name = trim($input['name'] ?? '');
    $type = trim($input['type'] ?? '');
    $description = trim($input['description'] ?? '');
    $geometry_type = trim($input['geometry_type'] ?? '');
    $latitude = $input['latitude'] ?? null;
    $longitude = $input['longitude'] ?? null;
    $radius_km = $input['radius_km'] ?? null;
    $polygon_geojson = $input['polygon_geojson'] ?? null;
    $sensitivity = trim($input['sensitivity'] ?? '');
    $auto_apply = isset($input['auto_apply']) ? (int)$input['auto_apply'] : null;
    $override_allowed = isset($input['override_allowed']) ? (int)$input['override_allowed'] : null;
    $active = isset($input['active']) ? (int)$input['active'] : null;
    $affected_artworks = isset($input['affected_artworks']) ? (int)$input['affected_artworks'] : null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Region ID is required"]);
        return;
    }

    $statement = mysqli_prepare($conn, "SELECT * FROM sensitive_regions WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "i", $id);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $currentRegion = mysqli_fetch_assoc($result);
    mysqli_stmt_close($statement);

    if (!$currentRegion) {
        http_response_code(404);
        echo json_encode(["success" => false, "error" => "Region not found"]);
        return;
    }

    $name = $name ?: $currentRegion['name'];
    $type = $type ?: $currentRegion['type'];
    $description = $description !== '' ? $description : $currentRegion['description'];
    $geometry_type = $geometry_type ?: $currentRegion['geometry_type'];
    $sensitivity = $sensitivity ?: $currentRegion['sensitivity'];
    $auto_apply = $auto_apply !== null ? $auto_apply : $currentRegion['auto_apply'];
    $override_allowed = $override_allowed !== null ? $override_allowed : $currentRegion['override_allowed'];
    $active = $active !== null ? $active : $currentRegion['active'];
    $affected_artworks = $affected_artworks !== null ? $affected_artworks : $currentRegion['affected_artworks'];

    if ($latitude === null) $latitude = $currentRegion['latitude'];
    if ($longitude === null) $longitude = $currentRegion['longitude'];
    if ($radius_km === null) $radius_km = $currentRegion['radius_km'];
    if ($polygon_geojson === null && $currentRegion['polygon_geojson']) {
        $polygon_geojson = json_decode($currentRegion['polygon_geojson'], true);
    }

    $polygon_json_string = null;
    if ($polygon_geojson !== null) {
        $polygon_json_string = json_encode($polygon_geojson);
    }

    $sql = "UPDATE sensitive_regions SET
        name = ?,
        type = ?,
        description = ?,
        geometry_type = ?,
        latitude = ?,
        longitude = ?,
        radius_km = ?,
        polygon_geojson = ?,
        sensitivity = ?,
        auto_apply = ?,
        override_allowed = ?,
        active = ?,
        affected_artworks = ?
    WHERE id = ?";

    $statement = mysqli_prepare($conn, $sql);
    if (!$statement) {
        throw new Exception("Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $statement,
        "ssssdddssiiiii",
        $name,
        $type,
        $description,
        $geometry_type,
        $latitude,
        $longitude,
        $radius_km,
        $polygon_json_string,
        $sensitivity,
        $auto_apply,
        $override_allowed,
        $active,
        $affected_artworks,
        $id
    );

    if (!mysqli_stmt_execute($statement)) {
        throw new Exception("Error: " . mysqli_stmt_error($statement));
    }

    echo json_encode([
        "success" => true,
        "message" => "Region updated successfully",
        "region" => [
            "id" => $id,
            "name" => $name,
            "type" => $type,
            "sensitivity" => $sensitivity,
            "active" => $active
        ]
    ]);

    mysqli_stmt_close($statement);
}

function onUpdateRegions($conn, $input) {
    $regionIds = $input['region_ids'] ?? [];
    $action = trim($input['action'] ?? '');

    if (empty($regionIds) || !is_array($regionIds)) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Region IDs array is required"]);
        return;
    }

    if (!in_array($action, ['activate', 'deactivate'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Invalid action. Use 'activate' or 'deactivate'"]);
        return;
    }

    $activeStatus = $action === 'activate' ? 1 : 0;
    $updates = 0;
    $failed = [];

    foreach ($regionIds as $regionId) {
        $id = intval($regionId);

        if ($id <= 0) {
            $failed[] = $regionId;
            continue;
        }

        $statement = mysqli_prepare($conn, "SELECT id FROM sensitive_regions WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($statement, "i", $id);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);
        $exist = mysqli_fetch_assoc($result);
        mysqli_stmt_close($statement);

        if (!$exist) {
            $failed[] = $id;
            continue;
        }

        $statement2 = mysqli_prepare($conn, "UPDATE sensitive_regions SET active = ? WHERE id = ?");
        if (!$statement2) {
            $failed[] = $id;
            continue;
        }

        mysqli_stmt_bind_param($statement2, "ii", $activeStatus, $id);

        if (mysqli_stmt_execute($statement2)) {
            $updates++;
        } else {
            $failed[] = $id;
        }

        mysqli_stmt_close($statement2);
    }

    $response = [
        "success" => $updates > 0,
        "message" => "$updates region(s) {$action}d successfully",
        "updated_count" => $updates,
        "total_requested" => count($regionIds)
    ];

    if (!empty($failed)) {
        $response["failed_ids"] = $failed;
        $response["message"] .= ". " . count($failed) . " region(s) failed to update.";
    }

    if ($updates === 0) {
        http_response_code(400);
        $response["error"] = "No regions were updated";
    }

    echo json_encode($response);
}

function deleteRegion($conn) {
    $regionIds = [];

    if (isset($_GET['id'])) {
        $regionIds = [intval($_GET['id'])];
    } else {
        $input = json_decode(file_get_contents('php://input'), true);
        $regionIds = $input['region_ids'] ?? [];
    }

    if (empty($regionIds) || !is_array($regionIds)) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Region ID(s) required"]);
        return;
    }

    $deleted = 0;
    $failed = [];

    foreach ($regionIds as $regionId) {
        $id = intval($regionId);

        if ($id <= 0) {
            $failed[] = $regionId;
            continue;
        }

        $statement = mysqli_prepare($conn, "SELECT id FROM sensitive_regions WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($statement, "i", $id);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);
        $exist = mysqli_fetch_assoc($result);
        mysqli_stmt_close($statement);

        if (!$exist) {
            $failed[] = $id;
            continue;
        }

        $statement2 = mysqli_prepare($conn, "DELETE FROM sensitive_regions WHERE id = ?");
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
        "message" => "$deleted region(s) deleted successfully",
        "deleted_count" => $deleted,
        "total_requested" => count($regionIds)
    ];

    if (!empty($failed)) {
        $response["failed_ids"] = $failed;
        $response["message"] .= ". " . count($failed) . " region(s) failed to delete.";
    }

    if ($deleted === 0) {
        http_response_code(400);
        $response["error"] = "Error";
    }

    echo json_encode($response);
}
?>