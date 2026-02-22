<?php
include("../config/db.php");

$id = $_GET['id'];

$query = "DELETE FROM school_class_books WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
