<?php
include("../config/db.php");

$school_id = $_POST['school_id'];
$page_no   = $_POST['page_no'];
$year      = $_POST['year'];

/* Check UNIQUE constraint manually */
$check = $conn->prepare("
    SELECT id FROM school_page
    WHERE school_id = ? AND year = ?
");
$check->bind_param("ii", $school_id, $year);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    header("Location: create.php?error=1");
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO school_page (school_id, page_no, year)
    VALUES (?, ?, ?)
");
$stmt->bind_param("iii", $school_id, $page_no, $year);
$stmt->execute();

header("Location: index.php");
exit;