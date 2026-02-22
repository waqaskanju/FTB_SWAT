<?php
include("../config/db.php");

$school_id = $_GET['school_id'] ?? 0;
$year = $_GET['year'] ?? date('Y');

/* ===============================
   1. Get School Information
================================ */
//$schoolSql = "SELECT * FROM schools WHERE id = ? AND scb.year = ?";
$schoolSql = "SELECT * FROM schools WHERE id = ?";
$stmt = $conn->prepare($schoolSql);
$stmt->bind_param("i", $school_id);
$stmt->execute();
$school = $stmt->get_result()->fetch_assoc();

if (!$school) {
    die("Invalid school");
}

/* ===============================
   2. Decide class range by level
================================ */
$startClass = 6;
$endClass = 8;

if ($school['level'] === 'High') {
    $endClass = 10;
} elseif ($school['level'] === 'Higher Secondary') {
    $endClass = 12;
}

/* ===============================
   3. Get Subjects (Books) for school
================================ */
$subjectsSql = "
SELECT DISTINCT b.id, b.name
FROM school_class_books scb
JOIN books b ON scb.book_id = b.id
JOIN school_classes sc ON scb.school_class_id = sc.id
WHERE sc.school_id = ?
ORDER BY b.name
";
$stmt = $conn->prepare($subjectsSql);
$stmt->bind_param("i", $school_id);
$stmt->execute();
$subjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

/* ===============================
   4. Get quantities class-wise
================================ */
$dataSql = "
SELECT c.name AS class_name, b.name AS subject, scb.quantity
FROM school_class_books scb
JOIN school_classes sc ON scb.school_class_id = sc.id
JOIN classes c ON sc.class_id = c.id
JOIN books b ON scb.book_id = b.id
WHERE sc.school_id = ?
";
$stmt = $conn->prepare($dataSql);
$stmt->bind_param("i", $school_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[$row['class_name']][$row['subject']] = $row['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>School Books Report</title>

<style>
body { font-family: Arial, sans-serif; margin: 40px; }
.header-main { text-align: center; font-weight: bold; font-size: 20px; text-transform: uppercase; }

.header-sub {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    font-weight: bold;
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
}

table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
th, td { border: 1px solid black; padding: 6px; text-align: center; }
th { background-color: #f2f2f2; }

.footer-section { margin-top: 60px; }
.footer-row { display: flex; justify-content: space-between; margin-bottom: 20px; }
.footer-row-last { display: flex; justify-content: space-between; margin-top: 120px; }

@media print {
    .page-break { page-break-after: always; }
}
</style>
</head>

<body>

<div class="header-main">
    School Name <u><?= htmlspecialchars($school['name']); ?></u>
</div>

<div class="header-sub">
    <span>Level: <?= $school['level']; ?></span>
    <span>EMIS: <?= $school['emis']; ?></span>
    <span>Page No: 1</span>
</div>

<?php
for ($class = $startClass; $class <= $endClass; $class++) {
    $className = $class . "th";
?>
<table>
<thead>
<tr>
    <th>Class</th>
    <?php foreach ($subjects as $sub): ?>
        <th><?= htmlspecialchars($sub['name']); ?></th>
    <?php endforeach; ?>
    <th></th>
</tr>
</thead>
<tbody>
<tr>
    <td><?= $className; ?></td>

    <?php foreach ($subjects as $sub): ?>
        <td>
            <?= $data[$className][$sub['name']] ?? 0; ?>
        </td>
    <?php endforeach; ?>

    <td></td>
</tr>
</tbody>
</table>
<?php } ?>

<div class="footer-section">
    <div class="footer-row">
        <strong>Received By: __________________</strong>
        <strong>Designation: ____________</strong>
        <strong>Contact No: ____________</strong>
        <strong>Signature: ____________</strong>
    </div>

    <div class="footer-row-last">
        <div><strong>Year: <?= date('Y'); ?></strong></div>
        <div><strong>School Stamp:</strong> ____________________</div>
    </div>
</div>

</body>
</html>
