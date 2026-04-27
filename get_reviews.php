<?php
$conn = new mysqli("localhost", "root", "", "bmcc_db");

if ($conn->connect_error) {
    die(json_encode([]));
}

$course = isset($_GET['course']) ? $conn->real_escape_string($_GET['course']) : '';

$sql = "SELECT * FROM CourseReviews WHERE course_name LIKE '%$course%'";
$result = $conn->query($sql);
$reviews = [];

while($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}

echo json_encode($reviews);
$conn->close();
?>