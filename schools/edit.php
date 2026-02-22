<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "SELECT * FROM schools WHERE id = $id";
$result = mysqli_query($conn, $query);
$school = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit School</title>
</head>
<body>

<h2>Edit School</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $school['id']; ?>">

    <label>School Name</label><br>
    <input type="text" name="name"
           value="<?= htmlspecialchars($school['name']); ?>" required><br><br>

    <label>Level</label><br>
    <select name="level" required>
        <?php
        $levels = ['Primary','Middle','High','Higher Secondary'];
        foreach ($levels as $lvl) {
            $selected = ($school['level'] == $lvl) ? "selected" : "";
            echo "<option value='$lvl' $selected>$lvl</option>";
        }
        ?>
    </select><br><br>

    <label>Tehsil</label><br>
    <select name="tehsil" required>
        <?php
        $tehsils = ['Charbagh','Bahrain','Kabal','Babuzai','Khwaza Khela','Matta','Barikot'];
        foreach ($tehsils as $t) {
            $selected = ($school['tehsil'] == $t) ? "selected" : "";
            echo "<option value='$t' $selected>$t</option>";
        }
        ?>
    </select><br><br>

    <label>EMIS Code</label><br>
    <input type="number" name="emis" value="<?= $school['emis']; ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
