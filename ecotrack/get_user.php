<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include "db.php";

// Hide HTML warnings from polluting JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

if (!isset($_GET['id'])) {
    echo json_encode(array("success" => false, "message" => "Missing user ID"));
    exit;
}

$id = intval($_GET['id']);
if ($id <= 0) {
    echo json_encode(array("success" => false, "message" => "Invalid user ID"));
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, ecoPoints FROM users WHERE id = ?");
if (!$stmt) {
    echo json_encode(array("success" => false, "message" => "SQL prepare failed: " . $conn->error));
    exit;
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // ✅ Safe for old PHP versions (no ??)
    $response = array(
        "success" => true,
        "user" => array(
            "id" => strval($user["id"]),
            "name" => isset($user["name"]) ? $user["name"] : "",
            "email" => isset($user["email"]) ? $user["email"] : "",
            "ecoPoints" => isset($user["ecoPoints"]) ? intval($user["ecoPoints"]) : 0
        )
    );

    echo json_encode($response);
} else {
    echo json_encode(array("success" => false, "message" => "User not found"));
}

$stmt->close();
$conn->close();
?>
