<?php
include("../config/db.php");

$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add School Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Add School Page</h3>

    <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger">
            A page record already exists for this school and year.
        </div>
    <?php } ?>

    <form action="store.php" method="post">

        <div class="mb-3">
            <label class="form-label">School</label>
            <select name="school_id" class="form-select" required>
                <option value="">Select School</option>
                <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
                    <option value="<?= $s['id']; ?>">
                        <?= htmlspecialchars($s['name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Page No</label>
            <input type="number" name="page_no" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Year</label>
            <input type="number" name="year" value="<?= date('Y'); ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>