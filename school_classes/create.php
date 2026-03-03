<?php
include("../config/db.php");

$schools = mysqli_query($conn, "SELECT id, name,level FROM schools ORDER BY name");
$classes = mysqli_query($conn, "SELECT id, name FROM classes ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Class to School</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Optional: Include your navbar if needed -->
    <?php // include("../includes/navbar.php"); ?>

    <div class="container mt-4">
        <h2 class="mb-4">Assign Class to School</h2>

        <form action="store.php" method="POST">
            <div class="mb-3">
                <label for="school_id" class="form-label">School</label>
                <select class="form-select" id="school_id" name="school_id" required>
                    <option value="">-- Select School --</option>
                    <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
                        <option value="<?= $s['id']; ?>">
                            <?= htmlspecialchars($s['name']); ?>
                             (<?= htmlspecialchars($s['level']); ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="class_id" class="form-label">Class</label>
                <select class="form-select" id="class_id" name="class_id" required>
                    <option value="">-- Select Class --</option>
                    <?php while ($c = mysqli_fetch_assoc($classes)) { ?>
                        <option value="<?= $c['id']; ?>">
                            <?= htmlspecialchars($c['name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (optional for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>