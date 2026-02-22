<?php
include("../config/db.php");

$id     = $_POST['id'];
$name   = trim($_POST['name']);
$level  = $_POST['level'];
$tehsil = $_POST['tehsil'];
$emis   = $_POST['emis'];

$query = "UPDATE schools
          SET name='$name',
              level='$level',
              tehsil='$tehsil',
              emis='$emis'
          WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
