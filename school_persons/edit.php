<?php
include("../config/db.php");

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT * FROM school_persons WHERE id = $id
    ")
);

$schools = mysqli_query($conn, "SELECT id, name FROM schools ORDER BY name");
$persons = mysqli_query($conn, "SELECT id, name FROM persons ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit School Person</title>
</head>
<body>

<h3>Edit School Person</h3>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $data['id']; ?>">

    <label>School</label>
    <select name="school_id" required>
        <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
            <option value="<?= $s['id']; ?>"
                <?= $s['id'] == $data['school_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['name']); ?>
            </option>
        <?php } ?>
    </select>

    <label>Person</label>
    <select name="person_id" required>
        <?php while ($p = mysqli_fetch_assoc($persons)) { ?>
            <option value="<?= $p['id']; ?>"
                <?= $p['id'] == $data['person_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['name']); ?>
            </option>
        <?php } ?>
    </select>

    <label>Role</label>
    <select name="role" required>
        <option value="head" <?= $data['role']=='head'?'selected':''; ?>>Head</option>
        <option value="received" <?= $data['role']=='received'?'selected':''; ?>>Received</option>
    </select>

    <label>Year</label>
    <input type="number" name="year" value="<?= $data['year']; ?>" required>

    <br><br>
    <button type="submit">Update</button>
    <a href="index.php">Cancel</a>
</form>

</body>
</html>
