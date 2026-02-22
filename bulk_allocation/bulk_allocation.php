<?php
include("../config/db.php");
include("../includes/navbar.php");
$schools = mysqli_query($conn, "SELECT id, name, level,emis FROM schools ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bulk Book Allocation</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Bulk Books Allocation</h2>

<label>Select School</label>
<select id="school_id">
    <option value="">-- Select School --</option>
    <?php while($s = mysqli_fetch_assoc($schools)) { ?>
        <option value="<?= $s['id']; ?>">
          
            <?= htmlspecialchars($s['name']); ?> (<?= $s['level']; ?>) (<?= $s['emis']; ?>)
        </option>
    <?php } ?>
</select>

<br><br>

<label>Select Year</label>
<select id="year">
    <?php for($y = date('Y'); $y >= 2026; $y--) { ?>
        <option value="<?= $y; ?>"><?= $y; ?></option>
    <?php } ?>
</select>

<br><br>

<div id="books_area"></div>

<script>
function loadBooks() {

    var school_id = $("#school_id").val();
    var year = $("#year").val();

    if(school_id != "") {
        $.ajax({
            url: "get_school_books.php",
            method: "POST",
            data: {school_id: school_id, year: year},
            success: function(response) {
                $("#books_area").html(response);
            }
        });
    }
}

$("#school_id, #year").change(function(){
    loadBooks();
});
</script>

</body>
</html>