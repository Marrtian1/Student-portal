<?php
session_start();
include 'db.php';
include 'header.php';

$message = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO students (student_id, password, name, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $student_id, $password, $name, $email);

    if ($stmt->execute()) {
        $message = "Student registered successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>

<h2>Register Student</h2>
<?php if ($message) echo "<p style='color:green;'>$message</p>"; ?>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post" class="form-box">
    Student ID: <input type="text" name="student_id" required><br>
    Password: <input type="password" name="password" required><br>
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    <input type="submit" value="Register">
</form>

<?php include 'footer.php'; ?>