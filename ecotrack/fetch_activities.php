<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include "db.php";

// ✅ Compatible with older PHP versions
$user_id = isset($_POST['user_id']) ? $_POST['user_id'] : '';

if (empty($user_id)) {
    echo json_encode([
        "success" => false,
        "message" => "Missing user_id"
    ]);
    exit;
}

$sql = "SELECT id, type, distanceKm, emissionKg, timestamp 
        FROM activities 
        WHERE user_id = ? 
        ORDER BY timestamp DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Database prepare failed",
        "error" => $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$activities = [];
while ($row = $result->fetch_assoc()) {
    $activities[] = $row;
}

if (count($activities) > 0) {
    echo json_encode($activities);
} else {
    echo json_encode([]); // ✅ Empty list if no data
}

$stmt->close();
$conn->close();
?>
