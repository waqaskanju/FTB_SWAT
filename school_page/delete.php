<?php
include("../config/db.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM school_page WHERE id=$id");

header("Location: index.php");
exit;