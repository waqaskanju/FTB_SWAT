<?php
include("../config/db.php");

$id        = $_POST['id'];
$school_id = $_POST['school_id'];
$person_id = $_POST['person_id'];
$role      = $_POST['role'];
$year      = $_POST['year'];

$stmt = $conn->prepare("
    UPDATE school_persons
    SET school_id = ?, person_id = ?, role = ?, year = ?
    WHERE id = ?
");

$stmt->bind_param("iisii", $school_id, $person_id, $role, $year, $id);

$stmt->execute();

header("Location: index.php");
exit;
