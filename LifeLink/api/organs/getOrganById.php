<?php

// =========================================
// SHOW ERRORS
// =========================================

ini_set('display_errors', 1);
error_reporting(E_ALL);


// =========================================
// JSON RESPONSE
// =========================================

header("Content-Type: application/json");


// =========================================
// DATABASE
// =========================================

include("../db.php");


// =========================================
// CHECK ID
// =========================================

if(!isset($_GET['id'])){

    echo json_encode([

        "success" => false,

        "message" => "Organ ID missing"

    ]);

    exit;
}


// =========================================
// GET ID
// =========================================

$id = $_GET['id'];


// =========================================
// QUERY
// =========================================

$sql = "

SELECT *

FROM organs

WHERE id = ?

LIMIT 1

";


// =========================================
// PREPARE
// =========================================

$stmt = mysqli_prepare(
    $conn,
    $sql
);


// =========================================
// CHECK QUERY
// =========================================

if(!$stmt){

    echo json_encode([

        "success" => false,

        "message" => mysqli_error($conn)

    ]);

    exit;
}


// =========================================
// BIND
// =========================================

mysqli_stmt_bind_param(

    $stmt,

    "i",

    $id
);


// =========================================
// EXECUTE
// =========================================

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);


// =========================================
// CHECK ORGAN
// =========================================

if(mysqli_num_rows($result) == 0){

    echo json_encode([

        "success" => false,

        "message" => "Organ not found"

    ]);

    exit;
}


// =========================================
// FETCH ORGAN
// =========================================

$organ =
    mysqli_fetch_assoc($result);


// =========================================
// RESPONSE
// =========================================

echo json_encode([

    "success" => true,

    "organ" => $organ

]);

?>