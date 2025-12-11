<?php
header("Content-Type: application/json");
session_start();

if (isset($_SESSION['karyawan_id'])) {
    echo json_encode(["logged_in" => true]);
} else {
    echo json_encode(["logged_in" => false]);
}
?>
