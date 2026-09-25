<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

include("../db.php");


// =========================================
// FILTER BY HOSPITAL
// =========================================

if (isset($_GET["hospital_id"])) {

    $hospital_id = $_GET["hospital_id"];


    $sql = "

    SELECT *

    FROM organs

    WHERE hospital_id = ?

    ORDER BY id DESC

    ";


    $stmt = mysqli_prepare(
        $conn,
        $sql
    );


    if (!$stmt) {

        echo json_encode([

            "success" => false,

            "error" => mysqli_error($conn)
        ]);

        exit;
    }


    mysqli_stmt_bind_param(

        $stmt,

        "i",

        $hospital_id
    );


    mysqli_stmt_execute($stmt);

    $result =
        mysqli_stmt_get_result($stmt);
}


// =========================================
// GET ALL ORGANS
// =========================================

else {

    $sql = "

    SELECT *

    FROM organs

    ORDER BY id DESC

    ";


    $result =
        mysqli_query($conn, $sql);


    if (!$result) {

        echo json_encode([

            "success" => false,

            "error" => mysqli_error($conn)
        ]);

        exit;
    }
}


// =========================================
// STORE DATA
// =========================================

$organs = [];

while (

    $row =
    mysqli_fetch_assoc($result)

) {

    $organs[] = $row;
}


// =========================================
// RESPONSE
// =========================================

echo json_encode([

    "success" => true,

    "organs" => $organs
]);

?>