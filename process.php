<?php
include 'db.php';

if (isset($_POST['add'])) {
    $sql = "INSERT INTO students (firstname, surname, dob, age, gender, address, mobile)
            VALUES ('$_POST[firstname]', '$_POST[surname]', '$_POST[dob]', '$_POST[age]', '$_POST[gender]', '$_POST[address]', '$_POST[mobile]')";
    $conn->query($sql);
    header("Location: index.php");
}

if (isset($_POST['delete'])) {
    $sql = "DELETE FROM students WHERE student_id='$_POST[student_id]'";
    $conn->query($sql);
    header("Location: index.php");
}

if (isset($_POST['update'])) {
    $sql = "UPDATE students SET firstname='$_POST[firstname]', surname='$_POST[surname]', dob='$_POST[dob]', age='$_POST[age]', gender='$_POST[gender]', address='$_POST[address]', mobile='$_POST[mobile]'
            WHERE student_id='$_POST[student_id]'";
    $conn->query($sql);
    header("Location: index.php");
}

if (isset($_POST['search'])) {
    $sql = "SELECT * FROM students WHERE student_id='$_POST[student_id]'";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        echo json_encode($row);
    }
}

$conn->close();
?>
