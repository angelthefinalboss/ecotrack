<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include "db.php";

$user_id = $_POST['user_id'] ?? '';

if (empty($user_id)) {
    echo json_encode(["success" => false, "message" => "Missing required user_id"]);
    exit;
}

$sql = "DELETE FROM activities WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "All activities cleared"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to clear activities"]);
}

$stmt->close();
$conn->close();
?>
