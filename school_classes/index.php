<?php
include("../config/db.php");
include("../includes/navbar.php");

$query = "
SELECT sc.id, s.name AS school_name, c.name AS class_name
FROM school_classes sc
JOIN schools s ON sc.school_id = s.id
JOIN classes c ON sc.class_id = c.id
ORDER BY s.name, c.name
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Classes</title>
</head>
<body>

<h2>School Classes</h2>
<a href="create.php">➕ Assign Class to School</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>School</th>
        <th>Class</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['school_name']); ?></td>
        <td><?= htmlspecialchars($row['class_name']); ?></td>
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
