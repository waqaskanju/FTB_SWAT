<?php
include("../config/db.php");

$school_id = intval($_POST['school_id']);
$year = intval($_POST['year']);

// school classes as ac
// classes as c
// books as b
// school class books as scb
// book per classes as bpc

$query = mysqli_query($conn, "
SELECT 
    sc.id AS school_class_id,
    c.name AS class_name,
    b.id AS book_id,
    b.name AS book_name,
    COALESCE(scb.quantity, 0) AS quantity
FROM school_classes sc
JOIN classes c ON sc.class_id = c.id
JOIN book_per_classes bpc ON bpc.class_id = c.id
JOIN books b ON b.id = bpc.book_id
LEFT JOIN school_class_books scb 
    ON scb.school_class_id = sc.id
    AND scb.book_id = b.id
    AND scb.year = '$year'
WHERE sc.school_id = $school_id
AND bpc.status = 1
ORDER BY c.id, bpc.order_no
");
?>

<form id="allocationForm">

<table border="1" cellpadding="5">
<tr>
    <th>Class</th>
    <th>Book</th>
    <th>Quantity</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) { ?>

<tr>
    <td><?= $row['class_name']; ?></td>
    <td><?= $row['book_name']; ?></td>
    <td>
        <input type="number" 
               name="quantity[<?= $row['school_class_id']; ?>][<?= $row['book_id']; ?>]" 
               min="0"
               value="<?= $row['quantity']; ?>">
    </td>
</tr>

<?php } ?>
</table>

<br>
<input type="hidden" name="year" value="<?= $year; ?>">
<button type="button" id="saveBtn">Save All</button>

</form>

<script>
$("#saveBtn").click(function(){

    $.ajax({
        url: "save_bulk_allocation.php",
        method: "POST",
        data: $("#allocationForm").serialize(),
        success: function(response){
            alert(response);
        }
    });

});
</script>