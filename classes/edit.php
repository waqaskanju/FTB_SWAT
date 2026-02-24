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
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Optional: Include your navbar if needed -->
    <?php // include("../includes/navbar.php"); ?>

    <div class="container mt-4">
        <h2 class="mb-4">Edit Class</h2>

        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?= $class['id']; ?>">

            <div class="mb-3">
                <label for="name" class="form-label">Class Name</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?= htmlspecialchars($class['name']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (optional for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>