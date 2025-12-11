<?php
header("Content-Type: application/json");
require_once "config.php";

if (!isset($_GET["id"])) {
    echo json_encode(["error" => "no id"]);
    exit;
}

$id = intval($_GET["id"]);

$stmt = $conn->prepare("SELECT id, name, birthDate, position, trainingHistory FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

echo json_encode($res->fetch_assoc());

$stmt->close();
$conn->close();
?>
