<?php
include("../config/db.php");

$id              = $_POST['id'];
$school_class_id = $_POST['school_class_id'];
$book_id         = $_POST['book_id'];
$quantity        = $_POST['quantity'];
$year            = $_POST['year'];

$query = "UPDATE school_class_books
          SET school_class_id=$school_class_id,
              book_id=$book_id,
              quantity=$quantity,
              year=$year
          WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
