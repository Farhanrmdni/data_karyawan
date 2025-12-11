<?php
require "config.php";

$sql = "
SELECT 
    e.id,
    e.name,
    e.birthDate,
    e.position,
    e.trainingHistory,
    COUNT(a.id) AS total_hadir
FROM employees e
LEFT JOIN attendance a ON a.employee_id = e.id
GROUP BY e.id
ORDER BY e.id DESC
";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
