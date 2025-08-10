<?php
include 'db.php';

if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];

    $sql = "DELETE FROM students WHERE student_id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>
