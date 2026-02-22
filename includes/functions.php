<?php
include("../config/db.php");
function convert_school_name_to_id($conn, $school_name){
    $q=$conn->prepare("SELECT id FROM schools WHERE name = ?");
    $q->bind_param("s", $school_name);
    $q->execute();
    $result = $q->get_result();
    $school = $result->fetch_assoc();
    return $school['id'] ?? 0;
}

function convert_school_id_to_name($conn, $school_id){
    $q = $conn->prepare("SELECT name FROM schools WHERE id = ?");
    $q->bind_param("i", $school_id);
    $q->execute();
    $result = $q->get_result();
    $school = $result->fetch_assoc();
    return $school['name'] ?? '';

}


function convert_person_name_to_id($conn, $person_name){
    $query='SELECT id FROM persons WHERE name = ?';
    $q=$conn->prepare($query);
    $q->bind_param("s", $person_name);
    $q->execute();
    $result = $q->get_result();
    $person = $result->fetch_assoc();
    return $person['id'] ?? 0;
}

function convert_person_id_to_name($conn, $person_id){
    $q = $conn->prepare("SELECT name FROM persons WHERE id = ?");
    $q->bind_param("i", $person_id);
    $q->execute();
    $result = $q->get_result();
    $person = $result->fetch_assoc();
    return $person['name'] ?? '';

}

function select_school_person_by_year($conn,$role,$year,$school_id){

    $q="select person_id from school_persons WHERE role=? AND Year=? AND school_id=?;";
    $q=$conn->prepare($q);
    $q->bind_param("ssi", $role, $year, $school_id);
    $q->execute();
    $result = $q->get_result();
    $person = $result->fetch_assoc();
   
    return $person['person_id'] ?? 0;
}


function select_person_data_by_id($conn,$person_id){
    $q="select * from persons WHERE id=?;";
    $q=$conn->prepare($q);
    $q->bind_param("i", $person_id);
    $q->execute();
    $result = $q->get_result();
    return $result->fetch_assoc() ?? [];
}

function convert_school_ID_to_level($conn,$school_id){
$q="select level from schools WHERE id=?;";
$q=$conn->prepare($q);
$q->bind_param("i", $school_id);
$q->execute();
$result = $q->get_result();
$school = $result->fetch_assoc();
$school_level=$school['level'];
switch ($school_level ?? '') {
    case 'Middle':
        return 'GMS';
    case 'High':
        return 'GHS';
    case 'Higher Secondary':
        return 'GHSS';
    default:
        return '';
}

}


function get_school_classes($conn, $school_id){
    $school_level=convert_school_ID_to_level($conn,$school_id);
    $classes=[];
    if($school_level=='GMS'){
        $classes=['6th', '7th', '8th'];
    }elseif($school_level=='GHS'){
        $classes=['6th', '7th', '8th', '9th', '10th'];
    }elseif($school_level=='GHSS'){
        $classes=['6th', '7th', '8th', '9th', '10th', '11th', '12th'];
    }
    return $classes;
}

function convert_class_name_to_id($conn, $class_name){
    $query='SELECT id FROM classes WHERE name = ?';
    $q=$conn->prepare($query);
    $q->bind_param("s", $class_name);
    $q->execute();
    $result = $q->get_result();
    $class = $result->fetch_assoc();
    return $class['id'] ?? 0;
}

function convert_class_id_to_name($conn, $class_id){
    $q = $conn->prepare("SELECT name FROM classes WHERE id = ?");
    $q->bind_param("i", $class_id);
    $q->execute();
    $result = $q->get_result();
    $class = $result->fetch_assoc();
    return $class['name'] ?? '';

}


function convert_book_name_to_id($conn, $book_name){
    $query='SELECT id FROM books WHERE name = ?';
    $q=$conn->prepare($query);
    $q->bind_param("s", $book_name);
    $q->execute();
    $result = $q->get_result();
    $book = $result->fetch_assoc();
    return $book['id'] ?? 0;
}

function convert_book_id_to_title($conn, $book_id){
    $q = $conn->prepare("SELECT name FROM books WHERE id = ?");
    $q->bind_param("i", $book_id);
    $q->execute();
    $result = $q->get_result();
    $book = $result->fetch_assoc();
    return $book['name'] ?? '';

}

function convert_book_id_to_nick_name($conn, $book_id){
    $q = $conn->prepare("SELECT nick_name FROM books WHERE id = ?");
    $q->bind_param("i", $book_id);
    $q->execute();
    $result = $q->get_result();
    $book = $result->fetch_assoc();
    return $book['nick_name'] ?? '';

}


function select_school_class_id($conn, $school_id, $class_id){
    $q = $conn->prepare("SELECT id  FROM school_classes WHERE school_id = ? AND class_id = ?");
    $q->bind_param("ii", $school_id, $class_id);
    $q->execute();
    $result = $q->get_result();
    $school_class = $result->fetch_assoc();
    return $school_class['id'] ?? 0;

}
?>