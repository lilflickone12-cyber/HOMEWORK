<?php
// post_homework.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';
session_start();

// require login & teacher role
if (empty($_SESSION['user_id']) || empty($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}
if ($_SESSION['user_role'] !== 'teacher') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Forbidden: teachers only']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$title = trim($input['title'] ?? '');
$classname = trim($input['classname'] ?? '');
$description = trim($input['description'] ?? '');
$due = $input['due'] ?? null;

$errors = [];
if ($title === '') $errors[] = 'Title is required.';
if ($classname === '') $errors[] = 'Class/subject is required.';

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO homework (title, classname, description, due, posted_by) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$title, $classname, $description ?: null, $due ?: null, $_SESSION['user_email'] ?? $_SESSION['user_id']]);
    $id = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'id' => $id]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Insert failed.']);
}
    