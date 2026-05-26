<?php
// ============================================
// includes/db.php — Database Connection
// ============================================

define('DB_HOST',     'localhost');
define('DB_USER',     'Mong');       // Change to your MySQL username
define('DB_PASS',     '123');           // Change to your MySQL password
define('DB_NAME',     'crud_db');
define('DB_CHARSET',  'utf8mb4');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        die(json_encode([
            'success' => false,
            'message' => 'Database connection failed: ' . $conn->connect_error
        ]));
    }
    $conn->set_charset(DB_CHARSET);
    return $conn;
}
