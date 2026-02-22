<?php
include("../config/db.php");
include("../includes/navbar.php");

$query = "SELECT * FROM schools ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schools</title>
</head>
<body>

<h2>Schools</h2>
<a href="create.php">➕ Add New School</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>School Name</th>
        <th>Level</th>
        <th>Tehsil</th>
        <th>EMIS</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= $row['level']; ?></td>
        <td><?= $row['tehsil']; ?></td>
        <td><?= $row['emis']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id']; ?>"
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
