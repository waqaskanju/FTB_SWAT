<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>

<h2>Add New Book</h2>

<form action="store.php" method="POST">
    <label>Book Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Nick Name</label><br>
    <input type="text" name="nick_name" required><br><br>

    <button type="submit">Save</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
