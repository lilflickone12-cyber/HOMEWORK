<?php
// logout.php
header('Content-Type: application/json; charset=utf-8');
session_start();
session_unset();
session_destroy();
setcookie(session_name(), '', time() - 3600, '/');
echo json_encode(['success' => true]);
