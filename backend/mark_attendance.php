<?php
session_start();
require "config.php";

if (!isset($_SESSION["karyawan_id"])) {
    echo json_encode(["status"=>"error", "message"=>"Tidak terautentikasi"]);
    exit;
}

$employee_id = $_SESSION["karyawan_id"];
$date = date("Y-m-d");
$time = date("H:i:s");

// CEK jika sudah absen hari ini
$check = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? AND date = ?");
$check->bind_param("is", $employee_id, $date);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status"=>"error", "message"=>"Anda sudah absen hari ini"]);
    exit;
}

// INSERT kehadiran
$stmt = $conn->prepare("INSERT INTO attendance (employee_id, date, time) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $employee_id, $date, $time);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success", "message"=>"Absen berhasil"]);
} else {
    echo json_encode(["status"=>"error", "message"=>"Gagal menyimpan absen"]);
}
