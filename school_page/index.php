<?php
include("../config/db.php");
include("../includes/navbar.php");

$query = "
SELECT sp.id, s.name AS school_name, sp.page_no, sp.year
FROM school_page sp
JOIN schools s ON sp.school_id = s.id
ORDER BY sp.year DESC, s.name
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Pages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">
  </head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>School Page Management</h3>
        <a href="create.php" class="btn btn-primary">➕ Add Page</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>School</th>
                <th>Page No</th>
                <th>Year</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['school_name']); ?></td>
                <td><?= $row['page_no']; ?></td>
                <td><?= $row['year']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $row['id']; ?>"
                       onclick="return confirm('Delete this record?')"
                       class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>