<!DOCTYPE html>
<html>
<head>
    <title>Add School</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Optional: Include your navbar if needed -->
    <?php // include("../includes/navbar.php"); ?>

    <div class="container mt-4">
        <h2 class="mb-4">Add New School</h2>

        <form action="store.php" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">School Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="level" class="form-label">Level</label>
                <select class="form-select" id="level" name="level" required>
                    <option value="">-- Select Level --</option>
                    <option value="Primary">Primary</option>
                    <option value="Middle">Middle</option>
                    <option value="High">High</option>
                    <option value="Higher Secondary">Higher Secondary</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tehsil" class="form-label">Tehsil</label>
                <select class="form-select" id="tehsil" name="tehsil" required>
                    <option value="">-- Select Tehsil --</option>
                    <option value="Charbagh">Charbagh</option>
                    <option value="Bahrain">Bahrain</option>
                    <option value="Kabal">Kabal</option>
                    <option value="Babuzai">Babuzai</option>
                    <option value="Khwaza Khela">Khwaza Khela</option>
                    <option value="Matta">Matta</option>
                    <option value="Barikot">Barikot</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="emis" class="form-label">EMIS Code</label>
                <input type="number" class="form-control" id="emis" name="emis" required>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        </form>
    </div>

    <!-- Bootstrap JS Bundle (optional for interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>