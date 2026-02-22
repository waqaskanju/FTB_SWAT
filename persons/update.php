<?php
include("../config/db.php");

$id = $_POST['id'];
$name = trim($_POST['name']);
$designation = trim($_POST['designation']);
$contact_no = trim($_POST['contact_no']);

$query = "UPDATE persons
          SET name='$name',
              designation='$designation',
              contact_no='$contact_no'
          WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
