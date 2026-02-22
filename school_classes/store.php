<?php
include("../config/db.php");

$school_id = $_POST['school_id'];
$class_id  = $_POST['class_id'];

if ($school_id == "" || $class_id == "") {
    die("All fields are required");
}

// prevent duplicate entry
$check = "SELECT id FROM school_classes
          WHERE school_id=$school_id AND class_id=$class_id";
$exists = mysqli_query($conn, $check);

if (mysqli_num_rows($exists) > 0) {
    die("This class is already assigned to the selected school.");
}

$query = "INSERT INTO school_classes (school_id, class_id)
          VALUES ($school_id, $class_id)";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
