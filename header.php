
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-store" />
    <title>Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header style="box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-bottom: 1px solid #ccc;">
    <h1>Student Portal</h1>
    <nav>
        <?php if (isset($_SESSION['student_id'])): ?>
            <a href="index.php">Dashboard</a>
            <a href="register.php">Register</a>
            <a href="students.php">Registered Students</a>
            <a href="logout.php">Logout (<?= $_SESSION['student_id'] ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>