<?php
include("../config/db.php");
include '../includes/functions.php';
include("../includes/navbar.php");
//$school_name = $_GET['school_name'] ?? '';
$school_id = $_GET['school_id'] ?? '';
$year = $_GET['year'] ?? date('Y');

//$school_id=convert_school_name_to_id($conn, $school_name);
$school_level=convert_school_ID_to_level($conn,$school_id);
$school_name=convert_school_id_to_name($conn, $school_id);
// $person_id=convert_person_name_to_id($conn, $person_name);
//
$role =  'head';
$head_id = select_school_person_by_year($conn,$role,$year,$school_id);
$head_name=convert_person_id_to_name($conn, $head_id);
$head_data=select_person_data_by_id($conn,$head_id);
$head_name=!empty($head_data['name']) ? $head_data['name'] : '';
$head_designation=!empty($head_data['designation']) ? $head_data['designation'] : '';
$head_cell=!empty($head_data['contact_no']) ? $head_data['contact_no'] : '';

$role =  'received';
$receiver_id = select_school_person_by_year($conn,$role,$year,$school_id);
$receiver_name=convert_person_id_to_name($conn, $receiver_id);
$receiver_data=select_person_data_by_id($conn,$receiver_id);
$receiver_name=$receiver_data['name'];
$receiver_designation=$receiver_data['designation'];
$receiver_cell=$receiver_data['contact_no'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Book Issue Report</title>
    <meta charset="UTF-8">
     <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
      <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css" integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../assets/css/styles.css"> 
    <style>
        body { font-family: Arial, sans-serif;  line-height: 1.6;  margin-top:0;}
        .header-main { text-align: center; font-weight: bold; font-size: 20px; text-transform: uppercase; }
        
        /* Layout for the three items on the second line */
        .header-sub { 
            display: flex; 
            justify-content: space-between;
            font-weight: bold;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 5px; font-size: 12px; table-layout: fixed;  }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        
        .footer-section { margin-top: 5px; }
        .footer-row { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .footer-row-last { display: flex; justify-content: space-between; margin-bottom: 5px; margin-top: 5px; }

        .signature-line { border-top: 1px solid black; width: 200px; margin-top: 5px; text-align: center; }
        
        .bi { font-size: 1.5rem; }
        @media print {
            .page-break { page-break-after: always; }
            .no-print { display: none; }
        }

    </style>
</head>
<body>
  <?php
  $previous_school_id = $school_id - 1; // Assuming school IDs are sequential
  $next_school_id = $school_id + 1; // Assuming school IDs are sequential
  ?>
<div class="row">
  <div class="col-1 text-center no-print"> <a href="./one_school.php?school_id=<?php echo $previous_school_id; ?>&year=<?php echo $year; ?>"><i class="bi bi-arrow-left-circle"></i>
</a></div>
    <div class="header-main col-10 text-right">
        School Name:   <b><u><?php echo $school_level; ?> <?php echo $school_name; ?></u></b>
        <a href="" class="no-print"><i class="bi bi-pencil"></i> </a>
    </div>
    <div class="col-1 text-center no-print"> <a href="./one_school.php?school_id=<?php echo $next_school_id; ?>&year=<?php echo $year; ?>"><i class="bi bi-arrow-right-circle"></i></a></div>
</div>


    <div class="header-sub">
        <span>School Head:   <u><?php echo $head_name; ?> (<?php echo $head_designation; ?>) </u></span>
        <span>Cell #: <u><?php echo $head_cell; ?></u></span>
        <span>Page No: <u><?php echo $page_no=1; ?></u></span>
    </div>
<?php 
$classes = get_school_classes($conn, $school_id);

foreach ($classes as $class_title):
?>

<table border="1">
    <thead>
        <tr>
            <th><?php echo $class_title; ?></th>
            <?php  
            $class_id = convert_class_name_to_id($conn, $class_title);

            $q = "SELECT book_id FROM book_per_classes 
                  WHERE class_id = $class_id 
                  ORDER BY order_no ASC";
            $result = mysqli_query($conn, $q);

            $books = []; // store book ids for reuse

            while($row = mysqli_fetch_assoc($result)){
                $book_id = $row['book_id'];
                $books[] = $book_id; // save book id

                $book_nick_name = convert_book_id_to_nick_name($conn, $book_id);
                echo "<th>$book_nick_name</th>";
            }

            $school_class_id = select_school_class_id($conn, $school_id, $class_id);
            ?>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Quantity</td>

            <?php 
            // loop again for each book
            foreach($books as $book_id){

                $q = "SELECT quantity FROM school_class_books 
                      WHERE school_class_id = $school_class_id 
                      AND book_id = $book_id 
                      AND year = $year";

                $result = mysqli_query($conn, $q);
                $row = mysqli_fetch_assoc($result);

                $quantity = $row['quantity'] ?? 0;

                echo "<td>$quantity</td>";
            }
            ?>
        </tr>
    </tbody>
</table>

<?php endforeach; ?>
  

    <div class="footer-section">
    <d class="footer-row">
      <strong> <span>Received By: <u><?php echo $receiver_name; ?></u></span></strong> 
      <strong><span>Designation:  <u><?php echo $receiver_designation; ?></u></span></strong> 
      <strong>Contact No: <u><?php echo $receiver_cell; ?></u> </strong>
      <strong> <span>Signature: ____________</span></strong> 
    </div>

        <div class="footer-row">
      

            
        </div>
                <div class="footer-row-last">

            <div><strong>Year: <?php echo $year; ?></strong></div>
            <div class="mt-1"><strong>School Stamp:</strong> ____________________</div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>