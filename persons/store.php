<?php
include("../config/db.php");

$name = trim($_POST['name']);
$designation = trim($_POST['designation']);
$contact_no = trim($_POST['contact_no']);
$contact_no = empty($contact_no) ? NULL : $contact_no;

if ($contact_no === NULL) {
    $contact_value = "NULL";   // no quotes
} else {
    $contact_value = "'" . mysqli_real_escape_string($conn, $contact_no) . "'";
}

if ($name == "") {
    die("Name is required");
}

try {
    $stmt = $conn->prepare("INSERT INTO persons (name, designation, contact_no) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $designation, $contact_no);
    $stmt->execute();
    header("Location: index.php");
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}


