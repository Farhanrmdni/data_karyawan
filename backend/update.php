<?php
header("Content-Type: application/json");
require_once "config.php";

$id = $_POST["id"];
$name = $_POST["name"];
$birthDate = $_POST["birthDate"];
$position = $_POST["position"];
$trainingHistory = $_POST["trainingHistory"];
$password = $_POST["password"];

// jika password tidak diisi, jangan update password
if ($password === "" || $password === null) {

    $stmt = $conn->prepare("UPDATE employees 
        SET name=?, birthDate=?, position=?, trainingHistory=? 
        WHERE id=?");

    $stmt->bind_param("ssssi", $name, $birthDate, $position, $trainingHistory, $id);

} else {

    $stmt = $conn->prepare("UPDATE employees 
        SET name=?, birthDate=?, position=?, trainingHistory=?, password=? 
        WHERE id=?");

    $stmt->bind_param("sssssi", $name, $birthDate, $position, $trainingHistory, $password, $id);
}

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}
?>
