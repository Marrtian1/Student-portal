<?php
session_start();
if (isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Welcome to the Student Portal</h1>
</header>

<div class="form-box" style="text-align: center;">
    <p>Please select an option below:</p>
    <a href="login.php" class="btn">Login (Existing Student)</a>
    <br><br>
    <a href="register.php" class="btn">Register (New Student)</a>
</div>

<footer>
    <p>&copy; 2025 Student Portal</p>
</footer>
</body>
</html>