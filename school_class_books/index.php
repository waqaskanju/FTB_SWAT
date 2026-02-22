<?php
include("../config/db.php");
include("../includes/navbar.php");

$query = "
SELECT scb.id,
       s.name AS school_name,
       c.name AS class_name,
       b.name AS book_name,
       scb.quantity,
       scb.year
FROM school_class_books scb
JOIN school_classes sc ON scb.school_class_id = sc.id
JOIN schools s ON sc.school_id = s.id
JOIN classes c ON sc.class_id = c.id
JOIN books b ON scb.book_id = b.id
ORDER BY scb.year DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Class Books</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">📘 School Class Books Allocation</h3>
        <a href="create.php" class="btn btn-primary">
            ➕ Add Allocation
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
