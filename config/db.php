<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ftb_swat";

// $host = "sql207.infinityfree.com";
// $user = "if0_40931478";
// $pass = "kanjuKhan37";
// $db = "if0_40931478_ftb";



$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>