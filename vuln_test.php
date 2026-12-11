<?php
// INTENTIONALLY VULNERABLE TEST SAMPLE FOR SAST VALIDATION ONLY
header('Content-Type: application/json');

$db = new PDO('sqlite:/tmp/test_dvwa_api.db');

// Finding 1 (Critical): Unparameterized SQL query via user-controlled query parameter
$userId = $_GET['user_id'] ?? '';
$sql = "SELECT id, username, role FROM users WHERE id = '" . $userId . "'";
$stmt = $db->query($sql);
$user = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;

// Finding 2 (Critical): OS command execution using unsanitized POST input
$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody, true);
$targetHost = $payload['host'] ?? '127.0.0.1';
$pingOutput = shell_exec("ping -c 1 " . $targetHost);

echo json_encode([
    'user' => $user,
    'diagnostics' => $pingOutput
]);
