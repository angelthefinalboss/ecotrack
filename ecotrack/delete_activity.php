<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include "db.php";

$user_id = $_POST['user_id'] ?? '';
$id = $_POST['id'] ?? '';

if (empty($user_id) || empty($id)) {
    echo json_encode(["success" => false, "message" => "Missing required fields"]);
    exit;
}

$sql = "DELETE FROM activities WHERE user_id=? AND id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $user_id, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Activity deleted"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to delete activity"]);
}

$stmt->close();
$conn->close();
?>
