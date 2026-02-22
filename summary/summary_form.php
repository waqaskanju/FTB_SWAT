<?php
include("../config/db.php");
include("../includes/navbar.php");

// Fetch classes
$classQuery = $conn->query("SELECT id, name FROM classes ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Books Allocation Report</title>
</head>
<body>

<h2>Books Allocation Report</h2>

<form method="GET" action="summary_report.php">
    
    <label>Select Class:</label>
    <select name="class_id" required>
        <option value="">-- Select Class --</option>
        <?php while($row = $classQuery->fetch_assoc()): ?>
            <option value="<?= $row['id']; ?>">
                <?= $row['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>
    
    <br><br>
    
    <label>Select Year:</label>
    <select name="year" required>
        <option value="">-- Select Year --</option>
        <?php for($y = 2026; $y <= date('Y'); $y++): ?>
            <option value="<?= $y; ?>"><?= $y; ?></option>
        <?php endfor; ?>
    </select>
    
    <br><br>
    
    <button type="submit">Generate Report</button>

</form>

</body>
</html>