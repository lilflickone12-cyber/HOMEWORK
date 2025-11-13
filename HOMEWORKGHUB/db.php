<?php
// db.php — Put in project root: C:\xampp\htdocs\HOMEWORKGHUB\db.php
// Adjust credentials below if your MySQL user/db differ.

$DB_HOST = '127.0.0.1';
$DB_NAME = 'homework';   // DB name you created earlier
$DB_USER = 'root';       // XAMPP default
$DB_PASS = '';           // XAMPP default (usually empty)

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (Exception $e) {
    // In dev show error — in production remove message
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB connection failed: ' . $e->getMessage()]);
    exit;
}
