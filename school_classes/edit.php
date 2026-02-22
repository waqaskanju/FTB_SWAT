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
</head>
<body>

<h2>Edit School Class</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $record['id']; ?>">

    <label>School</label><br>
    <select name="school_id" required>
        <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
            <option value="<?= $s['id']; ?>"
                <?= ($record['school_id'] == $s['id']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($s['name']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Class</label><br>
    <select name="class_id" required>
        <?php while ($c = mysqli_fetch_assoc($classes)) { ?>
            <option value="<?= $c['id']; ?>"
                <?= ($record['class_id'] == $c['id']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($c['name']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
