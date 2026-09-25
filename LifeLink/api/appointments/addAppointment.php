<?php

header("Content-Type: application/json");

include("../db.php");


// =====================================
// GET JSON DATA
// =====================================

$data = json_decode(

    file_get_contents("php://input"),

    true
);


// =====================================
// CHECK DATA
// =====================================

if(!$data){

    echo json_encode([

        "success" => false,

        "message" => "No data received"

    ]);

    exit;
}


// =====================================
// VALIDATION
// =====================================

if(

    !isset($data['hospital_id']) ||

    !isset($data['user_id']) ||

    !isset($data['ref_id']) ||

    !isset($data['person_name']) ||

    !isset($data['hospital_name']) ||

    !isset($data['hospital_email']) ||

    !isset($data['hospital_phone']) ||

    !isset($data['hospital_address']) ||

    !isset($data['date']) ||

    !isset($data['time'])

){

    echo json_encode([

        "success" => false,

        "message" => "Missing required fields",

        "data" => $data

    ]);

    exit;
}


// =====================================
// VALUES
// =====================================

$appt_type =
    $data['appt_type'] ?? "donor_verification";


$notes =
    $data['notes'] ?? "Offline donor verification";


// =====================================
// SQL
// =====================================

$sql = "

INSERT INTO appointments (

    hospital_id,
    user_id,
    appt_type,
    ref_id,
    person_name,

    hospital_name,
    hospital_email,
    hospital_phone,
    hospital_address,

    date,
    time,
    user_is_seen,
    notes

)

VALUES (

    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?

)

";


// =====================================
// PREPARE
// =====================================

$stmt = mysqli_prepare(

    $conn,
    $sql
);


// =====================================
// CHECK SQL
// =====================================

if(!$stmt){

    echo json_encode([

        "success" => false,

        "message" => mysqli_error($conn)

    ]);

    exit;
}


// =====================================
// BIND
// =====================================

mysqli_stmt_bind_param(

    $stmt,

    "iisissssssss",

    $data['hospital_id'],
    $data['user_id'],
    $appt_type,
    $data['ref_id'],
    $data['person_name'],

    $data['hospital_name'],
    $data['hospital_email'],
    $data['hospital_phone'],
    $data['hospital_address'],

    $data['date'],
    $data['time'],
    $notes
);


// =====================================
// EXECUTE
// =====================================

$success =
    mysqli_stmt_execute($stmt);


// =====================================
// RESPONSE
// =====================================

echo json_encode([

    "success" => $success,

    "mysql_error" => mysqli_error($conn)

]);

?>