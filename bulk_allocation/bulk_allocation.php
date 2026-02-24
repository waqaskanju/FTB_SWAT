<?php
include("../config/db.php");
include("../includes/navbar.php");
$schools = mysqli_query($conn, "SELECT id, name, level, emis FROM schools ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Classes Books Allocation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        body { background-color: #f8f9fa; }
        .allocation-header { margin-top: 30px; margin-bottom: 20px; border-left: 5px solid #0d6efd; padding-left: 15px; }
        .filter-card { border: none; border-radius: 10px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
    </style>
</head>
<body>

<div class="container pb-5">
    <div class="allocation-header">
        <h2 class="fw-bold">Bulk Books Allocation</h2>
        <p class="text-muted">Manage book distributions across schools and academic years.</p>
    </div>

    <div class="card filter-card mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Select School</label>
                    <select id="school_id" class="form-select">
                        <option value="">-- Search and Select School --</option>
                        <?php while($s = mysqli_fetch_assoc($schools)) { ?>
                            <option value="<?= $s['id']; ?>">
                                <?= htmlspecialchars($s['name']); ?> 
                                (<?= $s['level']; ?>) - [EMIS: <?= $s['emis']; ?>]
                            </option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Select Year</label>
                    <select id="year" class="form-select">
                        <?php for($y = 2026; $y <= date('Y') + 1; $y++) { ?>
                            <option value="<?= $y; ?>" <?= ($y == 2026) ? 'selected' : ''; ?>>
                                Academic Year <?= $y; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div id="books_area" class="mt-4">
        <div class="text-center text-muted p-5 bg-white border rounded shadow-sm">
            <i class="bi bi-info-circle"></i> Please select a school to begin the allocation process.
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function loadBooks() {
    var school_id = $("#school_id").val();
    var year = $("#year").val();

    if(school_id != "") {
        // Show a simple loading indicator while waiting
        $("#books_area").html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading books data...</p></div>');
        
        $.ajax({
            url: "get_school_books.php",
            method: "POST",
            data: {school_id: school_id, year: year},
            success: function(response) {
                $("#books_area").html(response);
            },
            error: function() {
                $("#books_area").html('<div class="alert alert-danger">Error loading data. Please try again.</div>');
            }
        });
    } else {
        $("#books_area").html('<div class="text-center text-muted p-5 bg-white border rounded shadow-sm">Please select a school to begin the allocation process.</div>');
    }
}

// Trigger load on change
$("#school_id, #year").change(function(){
    loadBooks();
});
</script>

</body>
</html>