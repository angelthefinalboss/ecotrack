<?php
header("Content-Type: application/json");
require "db.php";

if (!isset($_GET['user_id'])) {
    echo json_encode(["success" => false, "message" => "Missing user_id"]);
    exit;
}

$user_id = $conn->real_escape_string($_GET['user_id']);
$sql = "SELECT * FROM achievements WHERE user_id='$user_id'";
$result = $conn->query($sql);

$achievements = [];
while ($row = $result->fetch_assoc()) {
    $achievements[] = $row;
}

echo json_encode(["success" => true, "achievements" => $achievements]);

$conn->close();
?>
