<?php
include("../config/db.php");
include("../includes/navbar.php");

$query = "
SELECT sc.id, s.name AS school_name, s.level AS school_level, s.emis AS school_emis, c.name AS class_name
FROM school_classes sc
JOIN schools s ON sc.school_id = s.id
JOIN classes c ON sc.class_id = c.id
ORDER BY s.id, c.name ASC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Classes</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Your custom CSS (optional) -->
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">School Classes</h2>
        <a href="create.php" class="btn btn-primary mb-3">➕ Assign Class to School</a>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>School</th>
                    <th>Class</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['school_name']); ?>
                  (<?= htmlspecialchars($row['school_level']); ?>)
                  (<?= htmlspecialchars($row['school_emis']); ?>)
                  </td>
                    <td><?= htmlspecialchars($row['class_name']); ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?= $row['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure?')">Delete</a>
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