<?php
include 'conn.php';

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    exit;
}

// Hapus semua record attendance karyawan
$sql = "DELETE FROM attendance WHERE employee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Kehadiran berhasil direset.']);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}
?>
