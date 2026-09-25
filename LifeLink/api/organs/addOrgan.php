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
// DATABASE CONNECTION
// =========================================

include("../db.php");


// =========================================
// GET JSON DATA
// =========================================

$data = json_decode(

    file_get_contents("php://input"),

    true
);


// =========================================
// VALIDATION
// =========================================

if (!$data) {

    echo json_encode([

        "success" => false,

        "message" => "No data received"
    ]);

    exit;
}


// =========================================
// GET VALUES
// =========================================

$hospital_id = $data["hospital_id"];

$donor_id = isset($data["donor_id"])

    ? $data["donor_id"]

    : null;

$type = $data["organ_name"];

$blood_group = $data["blood_group"];

$donor_age = $data["donor_age"];

$details = "good condition";

$viability = intval(

    str_replace(

        "h",
        "",

        $data["viability"]
    )
);

$status = "available";

$posted_on = date("Y-m-d");


// =========================================
// INSERT QUERY
// =========================================

$sql = "

INSERT INTO organs (

    hospital_id,
    donor_id,
    type,
    blood_group,
    donor_age,
    details,
    viability,
    status,
    posted_on

)

VALUES (

    ?, ?, ?, ?, ?, ?, ?, ?, ?

)

";


// =========================================
// PREPARE QUERY
// =========================================

$stmt = mysqli_prepare(

    $conn,

    $sql
);


// =========================================
// CHECK QUERY
// =========================================

if (!$stmt) {

    echo json_encode([

        "success" => false,

        "message" => mysqli_error($conn)
    ]);

    exit;
    
}


// =========================================
// BIND VALUES
// =========================================

mysqli_stmt_bind_param(

    $stmt,

    "iissisiss",

    $hospital_id,
    $donor_id,
    $type,
    $blood_group,
    $donor_age,
    $details,
    $viability,
    $status,
    $posted_on
);


// =========================================
// EXECUTE
// =========================================

$success = mysqli_stmt_execute($stmt);


// =========================================
// RESPONSE
// =========================================

if ($success) {

    echo json_encode([

        "success" => true,

        "message" => "Organ added successfully"
    ]);
}

else {

    echo json_encode([

        "success" => false,

        "message" => mysqli_stmt_error($stmt)
    ]);
}

?>