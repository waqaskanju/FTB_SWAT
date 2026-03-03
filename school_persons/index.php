<?php
include("../config/db.php");
include("../includes/navbar.php");

$query = "
SELECT sp.id,
       s.name AS school_name,
       s.level AS school_level,
       p.name AS person_name,
       p.designation,
       sp.role,
       sp.year
FROM school_persons sp
JOIN schools s ON sp.school_id = s.id
JOIN persons p ON sp.person_id = p.id
ORDER BY sp.year DESC, s.name
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Persons</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">
  </head>
<body>

<div class="container mt-4">
    <h3>School Persons Assignment</h3>

    <a href="create.php" class="btn btn-primary mb-3">➕ Add Assignment</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Level</th>
                <th>School</th>
                <th>Person</th>
                <th>Designation</th>
                <th>Role</th>
                <th>Year</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['school_level']); ?></td>
                <td><?= htmlspecialchars($row['school_name']); ?></td>
                <td><?= htmlspecialchars($row['person_name']); ?></td>
                <td><?= htmlspecialchars($row['designation']); ?></td>
                <td><?= ucfirst($row['role']); ?></td>
                <td><?= $row['year']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $row['id']; ?>"
                       onclick="return confirm('Are you sure?')"
                       class="btn btn-sm btn-danger">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<!-- Bootstrap JS Bundle (optional for interactivity) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>