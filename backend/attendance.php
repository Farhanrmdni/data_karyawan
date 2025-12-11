<?php
// attendance.php
header('Content-Type: application/json');
require_once "conn.php";

$employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : 0;
$date = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');
$status = isset($_POST['status']) ? $_POST['status'] : 'Hadir';

if ($employee_id <= 0) {
    echo json_encode(["status" => "error", "message" => "employee_id tidak valid"]);
    exit;
}

// Cek apakah sudah absen hari ini
$checkStmt = $conn->prepare("SELECT id FROM attendance WHERE employee_id = ? AND date = ?");
$checkStmt->bind_param("is", $employee_id, $date);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Karyawan sudah absen hari ini"]);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Insert ke attendance
$ins = $conn->prepare("INSERT INTO attendance (employee_id, date, status) VALUES (?, ?, ?)");
if (!$ins) {
    echo json_encode(["status" => "error", "message" => $conn->error]);
    exit;
}
$ins->bind_param("iss", $employee_id, $date, $status);

if ($ins->execute()) {
    echo json_encode(["status" => "success", "message" => "Absen berhasil"]);
} else {
    echo json_encode(["status" => "error", "message" => $ins->error]);
}

$ins->close();
$conn->close();
?>
