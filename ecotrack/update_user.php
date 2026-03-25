<?php
// update_user.php - compatible version (no argument-unpacking)
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
include "db.php";

// suppress PHP warnings from breaking JSON output; keep fatal errors visible for debugging if needed
ini_set('display_errors', 0);
error_reporting(E_ERROR | E_PARSE);

// read input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data || !isset($data['id'])) {
    echo json_encode(["success" => false, "message" => "Invalid input or missing ID"]);
    exit;
}

$id = intval($data['id']);
$name = isset($data['name']) ? trim($data['name']) : null;
$ecoPoints = isset($data['ecoPoints']) ? intval($data['ecoPoints']) : null;

if ($name === null && $ecoPoints === null) {
    echo json_encode(["success" => false, "message" => "No fields to update"]);
    exit;
}

$fields = [];
$params = [];
$types = "";

if ($name !== null) {
    $fields[] = "name = ?";
    $params[] = $name;
    $types .= "s";
}
if ($ecoPoints !== null) {
    $fields[] = "ecoPoints = ?";
    $params[] = $ecoPoints;
    $types .= "i";
}

$sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
$params[] = $id;
$types .= "i";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "SQL prepare failed: " . $conn->error]);
    exit;
}

// bind_param requires variables passed by reference. Build an array of references.
$bindParams = [];
$bindParams[] = & $types; // first element is the types string (by reference)
for ($i = 0; $i < count($params); $i++) {
    $bindParams[] = & $params[$i];
}

// call bind_param using call_user_func_array (compatible with older PHP)
call_user_func_array([$stmt, 'bind_param'], $bindParams);

$ok = $stmt->execute();

if ($ok) {
    echo json_encode([
        "success" => true,
        "message" => "User updated successfully",
        "updatedPoints" => $ecoPoints
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Database update failed: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
exit;
?>
