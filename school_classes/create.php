<?php
include("../config/db.php");

$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
$classes = mysqli_query($conn, "SELECT id, name FROM classes ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Class to School</title>
</head>
<body>

<h2>Assign Class to School</h2>

<form action="store.php" method="POST">

    <label>School</label><br>
    <select name="school_id" required>
        <option value="">-- Select School --</option>
        <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
            <option value="<?= $s['id']; ?>">
                <?= htmlspecialchars($s['name']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Class</label><br>
    <select name="class_id" required>
        <option value="">-- Select Class --</option>
        <?php while ($c = mysqli_fetch_assoc($classes)) { ?>
            <option value="<?= $c['id']; ?>">
                <?= htmlspecialchars($c['name']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Save</button>

</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
