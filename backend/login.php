<?php
// backend/login.php
header('Content-Type: application/json');
session_start();
require_once "conn.php";

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    echo json_encode(["success"=>false,"message"=>"Username/password wajib diisi"]); exit;
}

$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s",$username);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
    $user = $res->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        echo json_encode(["success"=>true]);
    } else {
        echo json_encode(["success"=>false,"message"=>"Username atau password salah"]);
    }
} else {
    echo json_encode(["success"=>false,"message"=>"User tidak ditemukan"]);
}
$stmt->close(); $conn->close();
?>
