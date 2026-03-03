<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style><?php include("../css/style.css"); ?>  </style> 
  </head>
<body>
    <!-- Optional: Include your navbar if needed -->
    <?php // include("../includes/navbar.php"); ?>

    <div class="container mt-4">
        <h2 class="mb-4">Add New Book</h2>

        <form action="store.php" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Book Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="nick_name" class="form-label">Book Nick Name/ Short Name</label>
                <input type="text" class="form-control" id="nick_name" name="nick_name" required>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (optional for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>