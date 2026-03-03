<!DOCTYPE html>
<html>
<head>
    <title>School Books Management System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
        }

        header {
            background: #1f2937;
            color: white;
            padding: 15px 30px;
        }

        header h1 {
            margin: 0;
            font-size: 22px;
        }

        nav {
            background: #374151;
            padding: 10px 30px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-right: 15px;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
        }

        nav a:hover {
            background: #2563eb;
        }

        .container {
            padding: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        footer {
            text-align: center;
            padding: 15px;
            background: #e5e7eb;
            margin-top: 40px;
            color: #555;
        }
    </style>
</head>
<body>

<header>
    <h1>📚 School Books Management System</h1>
</header>

<nav>
    <!-- <a href="books/index.php">Books</a>
    <a href="classes/index.php">Classes</a> -->
    <a href="persons/index.php">Persons</a>
    <!-- <a href="schools/index.php">Schools</a> -->
    <!-- <a href="school_classes/index.php">School Classes</a> -->
    <a href="school_persons/index.php">School Persons</a>
    <!-- <a href="school_class_books/index.php">Book Allocation</a> -->
    <a href="reports/school_book_report_select.php">School Record</a>
    <a href="bulk_allocation/bulk_allocation.php">Bulk Allocation</a>
    <a href="summary/summary_form.php">Summary</a>
    <a href="school_page/index.php">School Pages</a>
    <a href="reports/zero_books_report.php">Zero Books Report</a>
</nav>

<div class="container">

    <div class="card">
        <h2>Welcome</h2>
        <p>
            This system is designed to manage school textbooks distribution,
            class-wise allocation, and yearly tracking of books received from stores.
        </p>
    </div>

    <div class="card">
        <h3>Available Modules</h3>
        <ul>
            <li><strong>Books:</strong> Master list of textbooks</li>
            <li><strong>Classes:</strong> Class definitions</li>
            <li><strong>Persons:</strong> Teachers / officials / store staff</li>
            <li><strong>Schools:</strong> School profiles with EMIS & tehsil</li>
            <li><strong>School Classes:</strong> Classes assigned to schools</li>
            <li><strong>Book Allocation:</strong> Class-wise book quantities per year</li>
        </ul>
    </div>

</div>

<footer>
    © <?= date('Y'); ?> School Books Management System
</footer>

</body>
</html>
