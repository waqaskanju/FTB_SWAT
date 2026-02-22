<?php
include("../config/db.php");

$id = $_POST['id'];
$name = trim($_POST['name']);
$nick_name = trim($_POST['nick_name']);

$query = "UPDATE books 
          SET name='$name', nick_name='$nick_name'
          WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
