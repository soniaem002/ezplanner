<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bmcc_db");

if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    echo json_encode([]);
    exit;
}

$result = $conn->query("SELECT * FROM semester_plans WHERE user_id = $user_id");
$plan = [];

while($row = $result->fetch_assoc()) {
    $plan[] = $row;
}

echo json_encode($plan);
$conn->close();
?>