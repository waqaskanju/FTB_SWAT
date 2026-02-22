<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "SELECT * FROM persons WHERE id = $id";
$result = mysqli_query($conn, $query);
$person = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Person</title>
</head>
<body>

<h2>Edit Person</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $person['id']; ?>">

    <label>Name</label><br>
    <input type="text" name="name"
           value="<?= htmlspecialchars($person['name']); ?>" required><br><br>

    <label>Designation</label><br>
    <input type="text" name="designation"
           value="<?= htmlspecialchars($person['designation']); ?>"><br><br>

    <label>Contact No</label><br>
    <input type="text" name="contact_no"
           value="<?= htmlspecialchars($person['contact_no']); ?>"><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
