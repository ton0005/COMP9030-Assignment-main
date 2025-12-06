<?php
header('Content-Type: application/json');

if (!isset($_FILES['image'])) {
    echo json_encode(['success' => false, 'error' => 'No file uploaded']);
    exit;
}

$uploadDir = __DIR__ . "/../pages/browse-art-list/img/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$file = $_FILES['image'];
$filename = uniqid() . "_" . basename($file['name']);
$targetFile = $uploadDir . $filename;

if (move_uploaded_file($file['tmp_name'], $targetFile)) {
    $url = "src/cycle3/pages/browse-art-list/img/" . $filename;
    echo json_encode(['success' => true, 'url' => $url]);
} else {
    echo json_encode(['success' => false, 'error' => 'Upload failed']);
}
