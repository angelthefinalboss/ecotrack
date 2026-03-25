<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['user_id'], $data['id'])) {
    echo json_encode(["success" => false, "message" => "Missing parameters"]);
    exit;
}

$user_id = $conn->real_escape_string($data['user_id']);
$id = $conn->real_escape_string($data['id']);
$title = $conn->real_escape_string($data['title']);
$description = $conn->real_escape_string($data['description']);
$requiredPoints = intval($data['requiredPoints']);
$unlocked = intval($data['unlocked']);
$unlockedAt = $unlocked ? "'" . $conn->real_escape_string($data['unlockedAt']) . "'" : "NULL";

$sql = "INSERT INTO achievements (id, user_id, title, description, requiredPoints, unlocked, unlockedAt)
        VALUES ('$id', '$user_id', '$title', '$description', $requiredPoints, $unlocked, $unlockedAt)
        ON DUPLICATE KEY UPDATE unlocked=$unlocked, unlockedAt=$unlockedAt";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Achievement updated"]);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}

$conn->close();
?>
