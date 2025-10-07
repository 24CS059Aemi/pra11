<?php
include 'db.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM students WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Student deleted successfully. <a href='view_students.php'>Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: view_students.php");
}
?>
