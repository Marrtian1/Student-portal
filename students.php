<?php include 'authorize.php';?>
<?php
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
include 'header.php';
?>

<h2>All Registered Students</h2>
<table border="1" cellpadding="10" cellspacing="0" style="margin: auto; background: white;">
    <tr>
        <th>ID</th><th>Student ID</th><th>Name</th><th>Email</th><th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM students");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['student_id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>
                <a href='update.php?id={$row['id']}'>Edit</a> |
                <a href='delete.php?id={$row['id']}' onclick='return confirm(\"⚠️ Are you sure you want to permanently delete this student record?\")'>Delete</a>
            </td>
        </tr>";
    }
    ?>
</table>

<?php include 'footer.php'; ?>