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
$class_name = $classRow['name'];

// Main Report Query
$sql = "
SELECT 
    b.name AS subject,
    SUM(scb.quantity) AS total_quantity
FROM school_class_books scb
INNER JOIN school_classes sc 
    ON scb.school_class_id = sc.id
INNER JOIN books b 
    ON scb.book_id = b.id
WHERE sc.class_id = ?
AND scb.year = ?
GROUP BY scb.book_id
ORDER BY b.name
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $class_id, $year);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Summary</title>
</head>
<body>

<h2>Books Allocation Summary</h2>

<p><strong>Class:</strong> <?= $class_name; ?></p>
<p><strong>Year:</strong> <?= $year; ?></p>

<table border="1" cellpadding="10">
    <tr>
        <th>Subject</th>
        <th>Total Allocated Books</th>
    </tr>

    <?php 
    $grand_total = 0;
    while($row = $result->fetch_assoc()):
        $grand_total += $row['total_quantity'];
    ?>
        <tr>
            <td><?= $row['subject']; ?></td>
            <td><?= $row['total_quantity']; ?></td>
        </tr>
    <?php endwhile; ?>

    <tr>
        <th>Grand Total</th>
        <th><?= $grand_total; ?></th>
    </tr>
</table>

<br>
<a href="report_form.php">Back</a>

</body>
</html>