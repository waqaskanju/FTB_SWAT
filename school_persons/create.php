<?php
include("../config/db.php");

$schools = mysqli_query($conn, "SELECT id, name, level FROM schools ORDER BY name ASC");
$persons = mysqli_query($conn, "SELECT id, name,designation,contact_no FROM persons ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add School Person</title>
    <!-- Required meta tag for responsive design -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Optional: Include your navbar if needed -->
    <?php // include("../includes/navbar.php"); ?>

    <div class="container mt-4">
        <h3 class="mb-4">Add School Person</h3>

        <form action="store.php" method="post">
            <div class="mb-3">
                <label for="school_id" class="form-label">School</label>
                <select class="form-select" id="school_id" name="school_id" required>
                    <option value="">Select School</option>
                    <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
                        <option value="<?= $s['id']; ?>">
                            <?= htmlspecialchars($s['name']); ?> (<?= $s['level']; ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="person_id" class="form-label">Person</label>
                <select class="form-select" id="person_id" name="person_id" required>
                    <option value="">Select Person</option>
                    <?php while ($p = mysqli_fetch_assoc($persons)) { ?>
                        <option value="<?= $p['id']; ?>">
                            <?= htmlspecialchars($p['name']); ?> -
                            <?= htmlspecialchars($p['designation']); ?>-
                             <?= htmlspecialchars($p['contact_no']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="head">Head Master / Principal</option>
                    <option value="received">Received By</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="year" class="form-label">Year</label>
                <input type="number" class="form-control" id="year" name="year" value="<?= date('Y'); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (optional for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>