<!DOCTYPE html>
<html>
<head>
    <title>Add School</title>
</head>
<body>

<h2>Add New School</h2>

<form action="store.php" method="POST">

    <label>School Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Level</label><br>
    <select name="level" required>
        <option value="">-- Select Level --</option>
        <option value="Primary">Primary</option>
        <option value="Middle">Middle</option>
        <option value="High">High</option>
        <option value="Higher Secondary">Higher Secondary</option>
    </select><br><br>

    <label>Tehsil</label><br>
    <select name="tehsil" required>
        <option value="">-- Select Tehsil --</option>
        <option value="Charbagh">Charbagh</option>
        <option value="Bahrain">Bahrain</option>
        <option value="Kabal">Kabal</option>
        <option value="Babuzai">Babuzai</option>
        <option value="Khwaza Khela">Khwaza Khela</option>
        <option value="Matta">Matta</option>
        <option value="Barikot">Barikot</option>
    </select><br><br>

    <label>EMIS Code</label><br>
    <input type="number" name="emis" required><br><br>

    <button type="submit">Save</button>

</form>

<a href="index.php">⬅ Back</a>

</body>
</html>
