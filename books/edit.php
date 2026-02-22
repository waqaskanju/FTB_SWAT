<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "SELECT * FROM books WHERE id = $id";
$result = mysqli_query($conn, $query);
$book = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>

<h2>Edit Book</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $book['id']; ?>">

    <label>Book Name</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($book['name']); ?>" required><br><br>

    <label>Nick Name</label><br>
    <input type="text" name="nick_name" value="<?= htmlspecialchars($book['nick_name']); ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
