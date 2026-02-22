<?php
include("../config/db.php");

$schools = mysqli_query($conn, "SELECT id, name,level FROM schools ORDER BY name ASC");
$persons = mysqli_query($conn, "SELECT id, name FROM persons ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add School Person</title>
</head>
<body>

<h3>Add School Person</h3>

<form action="store.php" method="post">

    <label>School</label>
    <select name="school_id" required>
        <option value="">Select School</option>
        <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
            <option value="<?= $s['id']; ?>">
                   <?= htmlspecialchars($s['name']); ?> (<?= $s['level']; ?>)
            </option>
        <?php } ?>
    </select>

    <label>Person</label>
    <select name="person_id" required>
        <option value="">Select Person</option>
        <?php while ($p = mysqli_fetch_assoc($persons)) { ?>
            <option value="<?= $p['id']; ?>">
                <?= htmlspecialchars($p['name']); ?>
            </option>
        <?php } ?>
    </select>

    <label>Role</label>
    <select name="role" required>
        <option value="head">Head Master / Principal</option>
        <option value="received">Received By</option>
    </select>

    <label>Year</label>
    <input type="number" name="year" value="<?= date('Y'); ?>" required>

    <br><br>
    <button type="submit">Save</button>
    <a href="index.php">Cancel</a>
</form>

</body>
</html>
