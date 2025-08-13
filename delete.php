<?php include 'authorize.php';?>
<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $conn->query("DELETE FROM students WHERE id = $id");
}
header("Location: students.php");
exit();