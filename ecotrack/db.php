<?php
// Disable HTML error output for clean JSON API responses
error_reporting(0);
ini_set('display_errors', 0);

// Database connection details
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ecotrack";

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    header("Content-Type: application/json");
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit;
}
?>
