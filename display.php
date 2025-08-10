<?php
include 'db.php';
$sql = "SELECT * FROM students";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table><tr><th>ID</th><th>Name</th><th>DOB</th><th>Age</th><th>Gender</th><th>Address</th><th>Mobile</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["student_id"]."</td><td>".$row["firstname"]." ".$row["surname"]."</td><td>".$row["dob"]."</td><td>".$row["age"]."</td><td>".$row["gender"]."</td><td>".$row["address"]."</td><td>".$row["mobile"]."</td></tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}
?>
