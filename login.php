<?php
session_start();
$conn = new mysqli("localhost", "root", "", "ezplanner");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Connection failed']);
    exit;
}

$email    = $conn->real_escape_string($_POST['email']);
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all fields']);
    exit;
}

$sql    = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);
$user   = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role']      = $user['role'];

    if ($user['role'] === 'admin') {
        echo json_encode(['status' => 'success', 'redirect' => 'admin.html', 'name' => $user['name']]);
    } else {
        echo json_encode(['status' => 'success', 'redirect' => 'planner.html', 'name' => $user['name']]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Wrong email or password']);
}

$conn->close();
?>
