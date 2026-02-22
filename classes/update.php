<?php
include("../config/db.php");

$id = $_POST['id'];
$name = trim($_POST['name']);

$query = "UPDATE classes SET name='$name' WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
