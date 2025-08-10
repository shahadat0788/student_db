<?php
include 'db.php';

if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];

    // Prepare new values, only update if field is not empty
    $updates = [];
    if (!empty($_POST['name'])) {
        $name = $conn->real_escape_string($_POST['name']);
        // Updating firstname only here, assuming no surname separate in your form
        $updates[] = "firstname = '$name'";
    }
    if (!empty($_POST['age'])) {
        $age = (int)$_POST['age'];
        $updates[] = "age = $age";
    }
    if (!empty($_POST['class'])) {
        $class = $conn->real_escape_string($_POST['class']);
        $updates[] = "class = '$class'";
    }

    if (count($updates) > 0) {
        $sql = "UPDATE students SET " . implode(", ", $updates) . " WHERE student_id = $id";
        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error updating record: " . $conn->error;
        }
    } else {
        echo "No fields to update.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
