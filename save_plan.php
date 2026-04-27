<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bmcc_db");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error']);
    exit;
}

$user_id = $_SESSION['user_id'] ?? 0;
$courses = json_decode($_POST['courses'], true);

if (!$user_id || empty($courses)) {
    echo json_encode(['status' => 'error', 'message' => 'No data']);
    exit;
}

// delete old plan first
$conn->query("DELETE FROM semester_plans WHERE user_id = $user_id");

// save new plan
foreach ($courses as $course) {
    $name     = $conn->real_escape_string($course['name']);
    $prof     = $conn->real_escape_string($course['professor']);
    $time     = $conn->real_escape_string($course['time']);
    $credits  = intval($course['credits']);
    $conn->query("INSERT INTO semester_plans (user_id, course_name, professor, time, credits) VALUES ('$user_id', '$name', '$prof', '$time', '$credits')");
}

echo json_encode(['status' => 'success']);
$conn->close();
?>