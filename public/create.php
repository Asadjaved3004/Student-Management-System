<?php
include "../config/db.php";

// Check if form is submitted
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $department = $_POST['department'];

    // Insert query
    $query = "INSERT INTO students (name, email, age, department) 
              VALUES ('$name', '$email', '$age', '$department')";
    mysqli_query($conn, $query);

    // Redirect to index.php
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">
<h2>Add New Student</h2>

<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Age:</label>
    <input type="number" name="age" required>

    <label>Department:</label>
    <input type="text" name="department">

    <button type="submit" name="submit">Save</button>
</form>

</div>
</body>
</html>
