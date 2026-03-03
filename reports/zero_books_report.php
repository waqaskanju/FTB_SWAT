<?php
include "../config/db.php";

$year = $_GET['year'] ?? date('Y');
$query = "
    SELECT 
        s.id,
        s.name,
        s.level,
        s.tehsil,
        s.emis,
        SUM(scb.quantity) as total_books
    FROM schools s
    LEFT JOIN school_classes sc 
        ON s.id = sc.school_id
    LEFT JOIN school_class_books scb 
        ON sc.id = scb.school_class_id
        AND scb.year = '$year'
    GROUP BY s.id
    HAVING total_books IS NULL OR total_books = 0
    ORDER BY s.name
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schools With Zero Books</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        a { text-decoration: none; }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">
                📊 Schools With Zero Books / No Records
            </h5>
        </div>

        <div class="card-body">

            <?php if(mysqli_num_rows($result) > 0) { ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>School Name</th>
                                <th>Level</th>
                                <th>Tehsil</th>
                                <th>EMIS</th>
                                <th>Total Books</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php 
                        $i = 1;
                        while($row = mysqli_fetch_assoc($result)) { 
                        ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><a href="../reports/one_school.php?school_id=<?= $row['id'] ?>&year=<?= $year ?>"><?= htmlspecialchars($row['name']); ?></a></td>
                                <td><?= $row['level']; ?></td>
                                <td><?= $row['tehsil']; ?></td>
                                <td><?= $row['emis']; ?></td>
                                <td class="text-center text-danger fw-bold">
                                    <?= $row['total_books'] ?? 0; ?>
                                </td>
                            </tr>
                        <?php } ?>

                        </tbody>
                    </table>
                </div>

            <?php } else { ?>

                <div class="alert alert-success text-center">
                    ✅ All schools have book records.
                </div>

            <?php } ?>

        </div>
    </div>

    <div class="mt-3">
        <a href="../dashboard.php" class="btn btn-secondary">
            ← Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>