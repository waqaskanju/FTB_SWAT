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
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Optional: Include your navbar if needed -->
    <?php // include("../includes/navbar.php"); ?>

    <div class="container mt-4">
        <h2 class="mb-4">Edit School</h2>

        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?= $school['id']; ?>">

            <div class="mb-3">
                <label for="name" class="form-label">School Name</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?= htmlspecialchars($school['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="level" class="form-label">Level</label>
                <select class="form-select" id="level" name="level" required>
                    <?php
                    $levels = ['Primary','Middle','High','Higher Secondary'];
                    foreach ($levels as $lvl) {
                        $selected = ($school['level'] == $lvl) ? "selected" : "";
                        echo "<option value='$lvl' $selected>$lvl</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="tehsil" class="form-label">Tehsil</label>
                <select class="form-select" id="tehsil" name="tehsil" required>
                    <?php
                    $tehsils = ['Charbagh','Bahrain','Kabal','Babuzai','Khwaza Khela','Matta','Barikot'];
                    foreach ($tehsils as $t) {
                        $selected = ($school['tehsil'] == $t) ? "selected" : "";
                        echo "<option value='$t' $selected>$t</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="emis" class="form-label">EMIS Code</label>
                <input type="number" class="form-control" id="emis" name="emis" 
                       value="<?= $school['emis']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (optional for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>