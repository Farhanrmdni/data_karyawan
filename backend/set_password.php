<?php
include "config.php";

// Ganti ID karyawan dan password baru sesuai keinginan
$id = 1;               // ID karyawan
$newPassword = "12345"; // password baru (plain text)

// Hash password
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

// Update database
mysqli_query($conn, "UPDATE employees SET password='$hash' WHERE id=$id");

echo "Password baru berhasil dibuat untuk karyawan ID $id!<br>";
echo "Password hash di DB: <pre>$hash</pre>";
?>
