<?php
include("../config/db.php");

$id        = $_POST['id'];
$school_id = $_POST['school_id'];
$page_no   = $_POST['page_no'];
$year      = $_POST['year'];

/* Check uniqueness excluding current record */
$check = $conn->prepare("
    SELECT id FROM school_page
    WHERE school_id = ? AND year = ? AND id != ?
");
$check->bind_param("iii", $school_id, $year, $id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    header("Location: edit.php?id=$id&error=1");
    exit;
}

$stmt = $conn->prepare("
    UPDATE school_page
    SET school_id=?, page_no=?, year=?
    WHERE id=?
");
$stmt->bind_param("iiii", $school_id, $page_no, $year, $id);
$stmt->execute();

header("Location: index.php");
exit;