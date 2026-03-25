<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include "db.php"; // make sure DB connection is here

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['email'], $data['password'])) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

$email = trim($data['email']);
$password = trim($data['password']);

$result = $conn->query("SELECT * FROM users WHERE email='$email' LIMIT 1");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        // ✅ Send full user data (just like signup)
        echo json_encode([
            "success" => true,
            "message" => "Login successful",
            "user" => [
                "id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email'],
                "ecoPoints" => isset($user['ecoPoints']) ? (int)$user['ecoPoints'] : 0

            ]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid password"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User not found"]);
}

$conn->close();
?>
