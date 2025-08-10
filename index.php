<?php
// Include database connection
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
        }
        .left-panel {
            width: 25%;
            background: #f4f4f4;
            padding: 20px;
            box-sizing: border-box;
            border-right: 1px solid #ccc;
        }
        .right-panel {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        h2 {
            margin-top: 0;
        }
        form {
            margin-bottom: 20px;
            padding: 10px;
            background: #fff;
            border: 1px solid #ddd;
        }
        input, button {
            padding: 8px;
            margin: 5px 0;
            width: 95%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #aaa;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>

<div class="left-panel">
    <h2>Student Management</h2>

    <!-- Search Form -->
    <form action="" method="POST">
        <h3>Search Student</h3>
        <input type="text" name="search_query" placeholder="Enter name or ID">
        <button type="submit" name="search">Search</button>
    </form>

    <!-- Add Student Form -->
    <form action="add.php" method="POST">
        <h3>Add Student</h3>
        <input type="text" name="name" placeholder="Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <input type="text" name="class" placeholder="Class" required>
        <button type="submit" name="add">Add</button>
    </form>

    <!-- Delete Student Form -->
    <form action="delete.php" method="POST">
        <h3>Delete Student</h3>
        <input type="number" name="id" placeholder="Student ID" required>
        <button type="submit" name="delete">Delete</button>
    </form>

    <!-- Update Student Form -->
    <form action="update.php" method="POST">
        <h3>Update Student</h3>
        <input type="number" name="id" placeholder="Student ID" required>
        <input type="text" name="name" placeholder="New Name">
        <input type="number" name="age" placeholder="New Age">
        <input type="text" name="class" placeholder="New Class">
        <button type="submit" name="update">Update</button>
    </form>

    <!-- Display Students -->
    <form action="" method="POST">
        <button type="submit" name="display">Display All Students</button>
    </form>
</div>

<div class="right-panel">
    <?php
    // Display all students
    if (isset($_POST['display'])) {
        include 'display.php';
    }

    // Search students
    if (isset($_POST['search'])) {
        $search_query = $_POST['search_query'];
        include 'search.php';
    }
    ?>
</div>

</body>
</html>
