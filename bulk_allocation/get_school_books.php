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

<table class="table table-hover table-striped mb-0 align-middle">
<thead>
<tr>
    <th class="ps-4">Class</th>
    <th>Book</th>
    <th style="width: 200px;" class="pe-4 text-center">Quantity</th>
</tr>
</thead>  
<tbody>
<?php while($row = mysqli_fetch_assoc($query)) { ?>

<tr class="bg-<?= strtolower($row['class_name']); ?>">
    <td class="ps-4 fw-bold text-secondary"><?= $row['class_name']; ?></td>
    <td><?= $row['book_name']; ?></td>
    <td>
        <input class="pe-4 text-center" type="number"
        class="form-control form-control-sm text-center mx-auto" 
               name="quantity[<?= $row['school_class_id']; ?>][<?= $row['book_id']; ?>]" 
               min="0"
               value="<?= $row['quantity']; ?>"
               style="max-width: 100px;"
               >
    </td>
</tr>

<?php } ?>
</table>

<div class="card-footer bg-white p-4 text-end">
<input type="hidden" name="year" value="<?= $year; ?>">
<button type="button" id="saveBtn" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">Save All</button>
</div>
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