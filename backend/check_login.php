<?php
include "config.php";

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Username tidak ditemukan"]);
    exit;
}

$user = $result->fetch_assoc();

$db_pass = trim($user["password"]); // antisipasi spasi tersembunyi

if ($password !== $db_pass) {
    echo json_encode([
        "status" => "error", 
        "message" => "Password salah",
        "debug" => [
            "input_password" => $password,
            "db_password" => $db_pass
        ]
    ]);
    exit;
}

echo json_encode(["status" => "success"]);
?>
