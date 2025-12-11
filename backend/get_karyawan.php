<?php
header('Content-Type: application/json');
session_start();
require_once "config.php";

// Periksa apakah karyawan sudah login
if (!isset($_SESSION['karyawan_id']) || empty($_SESSION['karyawan_id'])) {
    echo json_encode(["error" => "not logged in"]);
    exit;
}

$id = intval($_SESSION['karyawan_id']);

$stmt = $conn->prepare("SELECT id, name, birthDate, position, trainingHistory FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

echo json_encode($result->fetch_assoc());

$stmt->close();
$conn->close();
?>
