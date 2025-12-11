<?php
session_start();
require_once "config.php";

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$sql = "SELECT * FROM employees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "ID tidak ditemukan"]);
    exit;
}

$user = $res->fetch_assoc();

if ($password !== $user["password"]) {
    echo json_encode(["status" => "error", "message" => "Password salah"]);
    exit;
}

$_SESSION["karyawan_id"] = $user["id"];
$_SESSION["karyawan_nama"] = $user["name"];

echo json_encode(["status" => "success"]);
?>
