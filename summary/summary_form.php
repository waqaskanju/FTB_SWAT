<?php
include("../config/db.php");
include("../includes/navbar.php");

// Fetch classes
$classQuery = $conn->query("SELECT id, name FROM classes ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books Allocation Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .report-card { max-width: 600px; margin: 50px auto; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <div class="card report-card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Books Allocation Report</h4>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="summary_report.php">
                
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Select Class</label>
                        <select name="class_id" class="form-select" required>
                            <option value="" selected disabled>-- Choose Class --</option>
                            <?php while($row = $classQuery->fetch_assoc()): ?>
                                <option value="<?= $row['id']; ?>">
                                    <?= htmlspecialchars($row['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Select Year</label>
                        <select name="year" class="form-select" required>
                            <option value="" selected disabled>-- Choose Year --</option>
                            <?php for($y = 2024; $y <= 2026; $y++): ?>
                                <option value="<?= $y; ?>"><?= $y; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Generate Report
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>