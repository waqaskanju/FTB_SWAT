<?php
include("../config/db.php");

if (!isset($_GET['class_id']) || !isset($_GET['year'])) {
    die("Invalid Request");
}

$class_id = $_GET['class_id'];
$year = $_GET['year'];

// Get class name
$stmtClass = $conn->prepare("SELECT name FROM classes WHERE id = ?");
$stmtClass->bind_param("i", $class_id);
$stmtClass->execute();
$classResult = $stmtClass->get_result();
$classRow = $classResult->fetch_assoc();
$class_name = $classRow['name'] ?? 'N/A';

// Main Report Query
$sql = "
SELECT 
    b.name AS subject,
    SUM(scb.quantity) AS total_quantity
FROM school_class_books scb
INNER JOIN school_classes sc ON scb.school_class_id = sc.id
INNER JOIN books b ON scb.book_id = b.id
WHERE sc.class_id = ? AND scb.year = ?
GROUP BY scb.book_id
ORDER BY b.name";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $class_id, $year);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Summary - <?= $class_name ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Screen Styles */
        body { background-color: #f4f7f6; padding-top: 30px; }
        .report-container { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-bottom: 50px; }

        /* A4 Printing Optimization */
        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }
            body { background-color: white; padding-top: 0; }
            .report-container { box-shadow: none; padding: 0; margin: 0; width: 100%; }
            .no-print { display: none !important; }
            .table { border: 1px solid #000 !important; }
            th, td { border: 1px solid #000 !important; }
        }
    </style>
</head>
<body>

<div class="container report-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-primary mb-0">Books Allocation Summary</h2>
            <p class="text-muted">Generated on: <?= date('d M, Y') ?></p>
        </div>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-success me-2">Print Report</button>
            <a href="summary_form.php" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <p class="mb-1"><strong>Class:</strong> <span class="text-uppercase"><?= htmlspecialchars($class_name); ?></span></p>
            <p class="mb-1"><strong>Academic Year:</strong> <?= htmlspecialchars($year); ?></p>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Subject</th>
                <th class="text-center">Total Allocated Books</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_total = 0;
            if ($result->num_rows > 0):
                while($row = $result->fetch_assoc()):
                    $grand_total += $row['total_quantity'];
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['subject']); ?></td>
                    <td class="text-center"><?= number_format($row['total_quantity']); ?></td>
                </tr>
            <?php 
                endwhile; 
            else:
            ?>
                <tr>
                    <td colspan="2" class="text-center">No data found for this selection.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot class="table-group-divider">
            <tr class="table-secondary">
                <th class="text-end">Grand Total:</th>
                <th class="text-center"><?= number_format($grand_total); ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="mt-5 text-center d-none d-print-block">
        <hr>
        <p class="small">Official School Allocation Report - Confidential</p>
    </div>
</div>

</body>
</html>