<?php

if (getenv('CODESPACES') === 'true' || getenv('MYSQL_HOST')) {
    // CODESPACE
    define('DB_HOST', getenv('MYSQL_HOST'));
    define('DB_NAME', getenv('MYSQL_DATABASE'));
    define('DB_USER', getenv('MYSQL_USER'));
    define('DB_PASS', getenv('MYSQL_PASSWORD'));
    define('BASE_URL', '/cycle3');
} else {
    // LOCALHOST
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'web_dev_db');
    define('BASE_URL', '/COMP9030-Assignment/src/cycle3');
}

$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    $isJsonRequest =
        (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
        (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
        (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

    if ($isJsonRequest) {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Database connection failed',
            'debug' => [
                'errno' => mysqli_connect_errno(),
                'error' => mysqli_connect_error()
            ]
        ]);
    } else {
        echo "Error: Unable to connect to database.<br>";
        echo "Debugging errno: " . mysqli_connect_errno() . "<br>";
        echo "Debugging error: " . mysqli_connect_error() . "<br>";
    }
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);