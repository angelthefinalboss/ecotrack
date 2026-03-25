<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include "db.php";

$user_id   = isset($_POST['user_id']) ? $_POST['user_id'] : '';
$id        = isset($_POST['id']) ? $_POST['id'] : '';
$type      = isset($_POST['type']) ? $_POST['type'] : '';
$distance  = isset($_POST['distanceKm']) ? $_POST['distanceKm'] : '0';
$emission  = isset($_POST['emissionKg']) ? $_POST['emissionKg'] : '0';
$timestamp = isset($_POST['timestamp']) ? $_POST['timestamp'] : '';

if (empty($user_id) || empty($id) || empty($type) || empty($timestamp)) {
    echo json_encode(["success" => false, "message" => "Missing required fields"]);
    exit;
}

$sql = "INSERT INTO activities (id, user_id, type, distanceKm, emissionKg, timestamp)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

// ✅ Correct data types for binding
$stmt->bind_param("sssdds", $id, $user_id, $type, $distance, $emission, $timestamp);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Activity added successfully"]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to save activity",
        "error" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
