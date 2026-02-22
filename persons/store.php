<?php
include("../config/db.php");

$name = trim($_POST['name']);
$designation = trim($_POST['designation']);
$contact_no = trim($_POST['contact_no']);

if ($name == "") {
    die("Name is required");
}

$query = "INSERT INTO persons (name, designation, contact_no)
          VALUES ('$name', '$designation', '$contact_no')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
