<?php
include("../config/db.php");

$id        = $_POST['id'];
$school_id = $_POST['school_id'];
$class_id  = $_POST['class_id'];

$query = "UPDATE school_classes
          SET school_id=$school_id, class_id=$class_id
          WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
