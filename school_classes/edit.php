<?php
include("../config/db.php");

$id = $_GET['id'];

$record = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM school_classes WHERE id=$id")
);

$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
$classes = mysqli_query($conn, "SELECT id, name FROM classes ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit School Class</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Optional: Include your navbar if needed -->
    <?php // include("../includes/navbar.php"); ?>

    <div class="container mt-4">
        <h2 class="mb-4">Edit School Class</h2>

        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?= $record['id']; ?>">

            <div class="mb-3">
                <label for="school_id" class="form-label">School</label>
                <select class="form-select" id="school_id" name="school_id" required>
                    <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
                        <option value="<?= $s['id']; ?>"
                            <?= ($record['school_id'] == $s['id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($s['name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="class_id" class="form-label">Class</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <?php while ($c = mysqli_fetch_assoc($classes)) { ?>
                        <option value="<?= $c['id']; ?>"
                            <?= ($record['class_id'] == $c['id']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($c['name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (optional for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>