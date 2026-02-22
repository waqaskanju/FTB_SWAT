<?php
include("../config/db.php");

$name = trim($_POST['name']);
$nick_name = trim($_POST['nick_name']);

if ($name == "" || $nick_name == "") {
    die("All fields are required");
}

$query = "INSERT INTO books (name, nick_name) VALUES ('$name', '$nick_name')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
