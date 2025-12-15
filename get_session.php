<?php

header('Content-Type: application/json');
session_start();
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Not logged in']);
    exit;
}
echo json_encode(['username' => $_SESSION['username'], 'role' => $_SESSION['role']]);
?>
