<?php
include("../config/db.php");

$school_id = $_POST['school_id'];
$person_id = $_POST['person_id'];
$role      = $_POST['role'];
$year      = $_POST['year'];


$stmt = $conn->prepare("
    INSERT INTO school_persons (school_id, person_id, role, year)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param("iisi", $school_id, $person_id, $role, $year);

$stmt->execute();

header("Location: index.php");
exit;
