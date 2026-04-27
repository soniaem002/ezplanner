<?php
// 1. Connection: Changed "bmcc_db" to "ezplanner" to match your screenshot
$conn = new mysqli("localhost", "root", "", "ezplanner");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Connection failed']);
    exit;
}

$course      = $conn->real_escape_string($_POST['course'] ?? '');
$professor   = $conn->real_escape_string($_POST['professor'] ?? '');
$prof_rating = $conn->real_escape_string($_POST['professor_rating'] ?? '');
$workload    = $conn->real_escape_string($_POST['workload'] ?? '');
$difficulty  = $conn->real_escape_string($_POST['difficulty'] ?? '');
$comment     = $conn->real_escape_string($_POST['comment'] ?? '');

if (empty($course) || empty($comment)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing fields']);
    exit;
}

// 2. Table Name: Changed "coursereviews" to "CourseReviews" (Case Sensitive!)
$sql = "INSERT INTO CourseReviews 
        (course_name, professor, professor_rating, workload, difficulty, comment) 
        VALUES ('$course', '$professor', '$prof_rating', '$workload', '$difficulty', '$comment')";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
}

$conn->close();
?>
