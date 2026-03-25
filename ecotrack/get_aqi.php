<?php
header("Content-Type: application/json");

include "db.php";

// Fetch the latest reading from mq135_data
$sql = "SELECT raw_value, quality, created_at FROM mq135_data ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        "success" => true,
        "aqi" => (int) $row['raw_value'],
        "quality" => $row['quality'],
        "timestamp" => $row['created_at']
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No data found"
    ]);
}

$conn->close();
?>