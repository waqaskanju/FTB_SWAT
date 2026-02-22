<?php
include("../config/db.php");

$school_class_id = $_POST['school_class_id'];
$book_id         = $_POST['book_id'];
$quantity        = $_POST['quantity'];
$year            = $_POST['year'];

if ($school_class_id == "" || $book_id == "" || $quantity == "" || $year == "") {
    die("All fields are required");
}

$query = "INSERT INTO school_class_books
          (school_class_id, book_id, quantity, year)
          VALUES ($school_class_id, $book_id, $quantity, $year)";

if (mysqli_query($conn, $query)) {
    header("Location: create.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
