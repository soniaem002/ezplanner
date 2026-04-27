<?php
$status_msg = "";
$status_color = "#ffebee"; // Default light red
$text_color = "red";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "ezplanner");
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $status_msg = "Email already exists!";
    } else {
        if ($conn->query("INSERT INTO users (email, password) VALUES ('$email', '$password')")) {
            $status_msg = "Success! You can now login.";
            $status_color = "#e8f5e9"; // Light green
            $text_color = "green";
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EZPlanner - Register</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #ebf0ee; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .box { width: 100%; max-width: 400px; padding: 40px; background: white; border-radius: 20px; }
        input { width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 50px; box-sizing: border-box; }
        input:focus:invalid { border: 2px solid red; }
        input:focus:valid { border: 2px solid green; }
        button { width: 100%; padding: 15px; background: #1a1a2e; color: white; border: none; border-radius: 50px; font-weight: bold; }
        .status { padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <p style="text-align: center; color: #003DA5; font-weight: 700;">EZPLANNER</p>
        <?php if($status_msg != ""): ?>
            <div class="status" style="background: <?php echo $status_color; ?>; color: <?php echo $text_color; ?>;"><?php echo $status_msg; ?></div>
        <?php endif; ?>
        <h1 style="text-align: center;">Register</h1>
        <form method="POST">
            <input type="email" name="email" placeholder="CUNY Email" required>
            <input type="password" name="password" placeholder="Password (Min 6 chars)" minlength="6" required>
            <button type="submit">Sign Up</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="login.php" style="color:#003DA5; font-weight:bold;">Back to Login</a></p>
    </div>
</body>
</html>
