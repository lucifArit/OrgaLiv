<?php

header("Content-Type: application/json");

include("../db.php");


$data = json_decode(

    file_get_contents("php://input"),

    true
);


// VALIDATION

if(!isset($data["organ_id"])){

    echo json_encode([

        "success" => false,

        "message" => "Organ ID missing"

    ]);

    exit;
}


$organ_id = $data["organ_id"];


// UPDATE STATUS

$sql = "

UPDATE organs

SET status='booked'

WHERE id=?

";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


mysqli_stmt_bind_param(

    $stmt,

    "i",

    $organ_id
);


$success =
    mysqli_stmt_execute($stmt);


// RESPONSE

echo json_encode([

    "success" => $success

]);

?>