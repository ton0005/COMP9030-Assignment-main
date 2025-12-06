<?php
include 'session.inc.php'; // ensures session is started

header('Content-Type: application/javascript');

$user = [
    "user_id"   => $_SESSION['user_id'] ?? null,
    "full_name" => $_SESSION['full_name'] ?? null,
    "role"      => $_SESSION['role'] ?? 'user', // admin, artist, or user
    "avatar_url" => $_SESSION['avatar_url'] ?? null, // include avatar URL if available
];

echo "window.loggedInUser = " . json_encode($user) . ";";
