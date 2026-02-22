<?php
include("../config/db.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM school_persons WHERE id=$id");

header("Location: index.php");
exit;
