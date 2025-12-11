<?php
header("Content-Type: application/json");
require_once "config.php";

$name = $_POST["name"];
$birthDate = $_POST["birthDate"];
$position = $_POST["position"];
$trainingHistory = $_POST["trainingHistory"];
$password = $_POST["password"];

$stmt = $conn->prepare("INSERT INTO employees (name, birthDate, position, trainingHistory, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $birthDate, $position, $trainingHistory, $password);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}
