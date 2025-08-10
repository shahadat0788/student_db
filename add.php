<?php
include 'db.php';

if (isset($_POST['add'])) {
    // Escape input to prevent SQL injection
    $name = $conn->real_escape_string($_POST['name']);
    $age = (int)$_POST['age'];
    $class = $conn->real_escape_string($_POST['class']);

    // Assuming your DB columns: firstname, surname, class (adjust if needed)
    // If you want to split name into firstname and surname, you can do that here
    // For now, we will insert full name into firstname, surname empty
    $sql = "INSERT INTO students (firstname, surname, class, age) VALUES ('$name', '', '$class', $age)";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>
