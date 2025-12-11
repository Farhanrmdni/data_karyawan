<?php
header("Content-Type: application/json");
require_once "config.php";

$id = $_POST["id"];

$stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode(["status" => "success"]);
