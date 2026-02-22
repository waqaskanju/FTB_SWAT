<?php
include("../config/db.php");

$id = $_GET['id'];

$record = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM school_class_books WHERE id=$id")
);

$schoolClasses = mysqli_query($conn, "
SELECT sc.id, s.name AS school, c.name AS class
FROM school_classes sc
JOIN schools s ON sc.school_id = s.id
JOIN classes c ON sc.class_id = c.id
ORDER BY s.name, c.name
");

$books = mysqli_query($conn, "SELECT id, name FROM books ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Allocation</title>
</head>
<body>

<h2>Edit Book Allocation</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $record['id']; ?>">

    <label>School & Class</label><br>
    <select name="school_class_id" required>
        <?php while ($sc = mysqli_fetch_assoc($schoolClasses)) { ?>
            <option value="<?= $sc['id']; ?>"
                <?= ($record['school_class_id'] == $sc['id']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($sc['school'] . " - " . $sc['class']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Book</label><br>
    <select name="book_id" required>
        <?php while ($b = mysqli_fetch_assoc($books)) { ?>
            <option value="<?= $b['id']; ?>"
                <?= ($record['book_id'] == $b['id']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($b['name']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity" value="<?= $record['quantity']; ?>" required><br><br>

    <label>Year</label><br>
    <input type="number" name="year" value="<?= $record['year']; ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
