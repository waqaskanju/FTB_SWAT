<!DOCTYPE html>
<html>
<head>
    <title>Add Person</title>
</head>
<body>

<h2>Add New Person</h2>

<form action="store.php" method="POST">
    <label>Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Designation</label><br>
    <input type="text" name="designation"><br><br>

    <label>Contact No</label><br>
    <input type="text" name="contact_no"><br><br>

    <button type="submit">Save</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
