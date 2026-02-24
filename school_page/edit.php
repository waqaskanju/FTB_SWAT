<?php
include("../config/db.php");

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM school_page WHERE id=$id")
);

$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit School Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Edit School Page</h3>

    <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger">
            Another record already exists for this school and year.
        </div>
    <?php } ?>

    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="mb-3">
            <label class="form-label">School</label>
            <select name="school_id" class="form-select" required>
                <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
                    <option value="<?= $s['id']; ?>"
                        <?= $s['id']==$data['school_id']?'selected':''; ?>>
                        <?= htmlspecialchars($s['name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Page No</label>
            <input type="number" name="page_no"
                   value="<?= $data['page_no']; ?>"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Year</label>
            <input type="number" name="year"
                   value="<?= $data['year']; ?>"
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>