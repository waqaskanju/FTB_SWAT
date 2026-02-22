<?php
include("../config/db.php");

$name = trim($_POST['name']);

if ($name == "") {
    die("Class name is required");
}

$query = "INSERT INTO classes (name) VALUES ('$name')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
