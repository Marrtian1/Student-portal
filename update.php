<?php include 'authorize.php';?>
<?php

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<p style='color:red;'>No student ID provided.</p>";
    include 'footer.php';
    exit();
}

$student = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("UPDATE students SET name='$name', email='$email' WHERE id=$id");
    echo "<p style='color:green;'>Record updated successfully!</p>";
    header("Refresh:2; url=students.php");
}
?>

<h2>Edit Student</h2>
<form method="post" class="form-box">
    Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>"><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>"><br>
    <input type="submit" value="Update">
</form>

<?php include 'footer.php'; ?>