<?php
include("../config/db.php");

/* Fetch all schools */
$schools = mysqli_query($conn, "SELECT id, name, level FROM schools ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>School Books Report</title>

<style>
body { font-family: Arial, sans-serif; background: #f5f5f5; }
.container {
    width: 450px;
    margin: 80px auto;
    background: #fff;
    padding: 25px;
    border-radius: 6px;
    box-shadow: 0 0 10px rgba(0,0,0,.1);
}
h2 { text-align: center; margin-bottom: 25px; }
label { font-weight: bold; display: block; margin-top: 15px; }
select, input, button {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
}
button {
    margin-top: 25px;
    background: #0d6efd;
    color: #fff;
    border: none;
    font-size: 16px;
    cursor: pointer;
}
button:hover { background: #0b5ed7; }
</style>
</head>

<body>

<div class="container">
    <h2>School Books Report</h2>

    <form action="one_school.php" method="get">
        
        <label>Select School</label>
        <select name="school_id" required>
            <option value="">-- Select School --</option>
            <?php while ($row = mysqli_fetch_assoc($schools)) { ?>
                <option value="<?= $row['id']; ?>">
                    <?= htmlspecialchars($row['name']); ?> (<?= $row['level']; ?>)
                </option>
            <?php } ?>
        </select>

        <label>Select Year</label>
        <input type="number" name="year" value="<?= date('Y'); ?>" required>

        <button type="submit">View Report</button>
    </form>
</div>

</body>
</html>
