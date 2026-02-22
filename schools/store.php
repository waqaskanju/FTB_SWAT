<?php
include("../config/db.php");

$name   = trim($_POST['name']);
$level  = $_POST['level'];
$tehsil = $_POST['tehsil'];
$emis   = $_POST['emis'];

if ($name == "" || $level == "" || $tehsil == "" || $emis == "") {
    die("All fields are required");
}

$query = "INSERT INTO schools (name, level, tehsil, emis)
          VALUES ('$name', '$level', '$tehsil', '$emis')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
