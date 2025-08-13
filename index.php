<?php include 'authorize.php';?>
<?php
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include 'header.php';

?>

<div class="form-box" style="text-align: center;">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
    <p>This is your portal</p>
    <a href="students.php" class="btn">View Registered Students</a>
</div>

<?php include 'footer.php'; ?>