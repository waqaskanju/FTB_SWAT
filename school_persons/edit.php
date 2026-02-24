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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit School Person</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">✏️ Edit School Person</h5>
        </div>

        <div class="card-body">

            <form action="update.php" method="post">

                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <!-- School -->
                <div class="mb-3">
                    <label class="form-label">School</label>
                    <select name="school_id" class="form-select" required>
                        <?php while ($s = mysqli_fetch_assoc($schools)) { ?>
                            <option value="<?= $s['id']; ?>"
                                <?= $s['id'] == $data['school_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Person -->
                <div class="mb-3">
                    <label class="form-label">Person</label>
                    <select name="person_id" class="form-select" required>
                        <?php while ($p = mysqli_fetch_assoc($persons)) { ?>
                            <option value="<?= $p['id']; ?>"
                                <?= $p['id'] == $data['person_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="head" <?= $data['role']=='head'?'selected':''; ?>>
                            Head Master / Principal
                        </option>
                        <option value="received" <?= $data['role']=='received'?'selected':''; ?>>
                            Received By
                        </option>
                    </select>
                </div>

                <!-- Year -->
                <div class="mb-3">
                    <label class="form-label">Year</label>
                    <input type="number"
                           name="year"
                           value="<?= $data['year']; ?>"
                           class="form-control"
                           required>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>