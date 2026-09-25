<?php

// =========================================
// SHOW ERRORS
// =========================================

ini_set('display_errors', 1);
error_reporting(E_ALL);


// =========================================
// JSON HEADER
// =========================================

header("Content-Type: application/json");


// =========================================
// DATABASE
// =========================================

include("../db.php");


// =========================================
// CHECK CONNECTION
// =========================================

if (!$conn) {

    echo json_encode([

        "success" => false,

        "requests" => [],

        "message" => "Database connection failed"
    ]);

    exit;
}


// =========================================
// QUERY
// =========================================

$sql = "

SELECT *

FROM requests

ORDER BY id DESC

";


// =========================================
// EXECUTE
// =========================================

$result = mysqli_query(

    $conn,
    $sql
);


// QUERY ERROR

if (!$result) {

    echo json_encode([

        "success" => false,

        "requests" => [],

        "message" => mysqli_error($conn)
    ]);

    exit;
}


// =========================================
// FETCH DATA
// =========================================

$requests = [];

while (

    $row =
    mysqli_fetch_assoc($result)

) {

    $requests[] = $row;
}


// =========================================
// RESPONSE
// =========================================

echo json_encode([

    "success" => true,

    "requests" => $requests
]);

?>