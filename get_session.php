<?php
session_start();
echo json_encode([
    'name' => isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Student'
]);
?>