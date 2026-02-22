<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "SELECT * FROM classes WHERE id = $id";
$result = mysqli_query($conn, $query);
$class = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Class</title>
</head>
<body>

<h2>Edit Class</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $class['id']; ?>">

    <label>Class Name</label><br>
    <input type="text" name="name"
           value="<?= htmlspecialchars($class['name']); ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
