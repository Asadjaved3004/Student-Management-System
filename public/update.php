<?php
include "../config/db.php";

// Get student ID from URL
$id = $_GET['id'];

// Fetch student data
$query = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);

// Check if update form is submitted
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $department = $_POST['department'];

    // Update query
    $updateQuery = "UPDATE students 
                    SET name='$name', email='$email', age='$age', department='$department' 
                    WHERE id=$id";
    mysqli_query($conn, $updateQuery);

    // Redirect to index.php
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
<h2>Edit Student</h2>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?= $student['name']; ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $student['email']; ?>" required>

    <label>Age:</label>
    <input type="number" name="age" value="<?= $student['age']; ?>" required>

    <label>Department:</label>
    <input type="text" name="department" value="<?= $student['department']; ?>">

    <button type="submit" name="update">Update</button>
</form>

</div>
</body>
</html>
