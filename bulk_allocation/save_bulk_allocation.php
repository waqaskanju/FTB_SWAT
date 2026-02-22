<?php
include("../config/db.php");

$year = intval($_POST['year']);

foreach($_POST['quantity'] as $school_class_id => $books) {

    foreach($books as $book_id => $qty) {

        $school_class_id = intval($school_class_id);
        $book_id = intval($book_id);
        $qty = intval($qty);

        $check = mysqli_query($conn, "
            SELECT id FROM school_class_books
            WHERE school_class_id = $school_class_id
            AND book_id = $book_id
            AND year = '$year'
        ");

        if(mysqli_num_rows($check) > 0) {

            mysqli_query($conn, "
                UPDATE school_class_books
                SET quantity = $qty
                WHERE school_class_id = $school_class_id
                AND book_id = $book_id
                AND year = '$year'
            ");

        } else {

            if($qty > 0) {
                mysqli_query($conn, "
                    INSERT INTO school_class_books 
                    (school_class_id, book_id, quantity, year)
                    VALUES ($school_class_id, $book_id, $qty, '$year')
                ");
            }
        }
    }
}

echo "Books Allocation Saved Successfully!";