<?php
include("../config/db.php");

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
    <title>Add Allocation</title>
</head>
<body>

<h2>Add Single Book Allocation</h2>

<form action="store.php" method="POST">

    <label>School & Class</label><br>
    <select name="school_class_id" required>
        <option value="">-- Select School & Class --</option>
        <?php while ($sc = mysqli_fetch_assoc($schoolClasses)) { ?>
            <option value="<?= $sc['id']; ?>">
                <?= htmlspecialchars($sc['school'] . " - " . $sc['class']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Book</label><br>
    <select name="book_id" required>
        <option value="">-- Select Book --</option>
        <?php while ($b = mysqli_fetch_assoc($books)) { ?>
            <option value="<?= $b['id']; ?>">
                <?= htmlspecialchars($b['name']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity" min="1" required><br><br>

    <label>Year</label><br>
    <input type="number" name="year" value="<?= date('Y'); ?>" required><br><br>

    <button type="submit">Save</button>

</form>

<a href="school_class_books.php">⬅ Back</a>

</body>
</html>
