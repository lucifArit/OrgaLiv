<?php

header("Content-Type: application/json");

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
        "message" => "Invalid donor data"
    ]);

    exit;
}


// =========================================
// REQUIRED USER ID
// =========================================

if (
    !isset($data['user_id']) ||
    empty($data['user_id'])
) {

    echo json_encode([
        "success" => false,
        "message" => "User ID is required"
    ]);

    exit;
}


$user_id = $data['user_id'];


// =========================================
// CHECK EXISTING DONOR
// =========================================

$checkSql = "

    SELECT id

    FROM donors

    WHERE user_id = ?

    LIMIT 1

";


$checkStmt = mysqli_prepare(
    $conn,
    $checkSql
);


if (!$checkStmt) {

    echo json_encode([
        "success" => false,
        "message" => "Unable to check donor status"
    ]);

    exit;
}


mysqli_stmt_bind_param(
    $checkStmt,
    "i",
    $user_id
);


mysqli_stmt_execute(
    $checkStmt
);


$checkResult =
    mysqli_stmt_get_result($checkStmt);


$existingDonor =
    mysqli_fetch_assoc($checkResult);


mysqli_stmt_close($checkStmt);


// =========================================
// DONOR ALREADY EXISTS
// =========================================

if ($existingDonor) {

    echo json_encode([

        "success" => false,

        "message" =>
            "You are already registered as a donor"

    ]);

    exit;
}


// =========================================
// SQL
// =========================================

$sql = "

INSERT INTO donors (

    user_id,
    hospital_id,
    name,
    age,
    phone,
    email,
    blood_group,
    city,
    medical_history,
    organs,
    family_member_name,
family_member_relation,
family_member_phone,
    verification_status,
    pledged_on,
    is_seen

)

VALUES (

   ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
?, ?, ?,

'pending',

CURDATE(),

0
)

";


// =========================================
// PREPARE
// =========================================

$stmt = mysqli_prepare(
    $conn,
    $sql
);


// =========================================
// CHECK SQL
// =========================================

if (!$stmt) {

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

    "iisssssssssss",

    $data['user_id'],
    $data['hospital_id'],
    $data['name'],
    $data['age'],
    $data['phone'],
    $data['email'],
    $data['blood_group'],
    $data['city'],
    $data['medical_history'],
    $data['organs'],
    $data['family_member_name'],
    $data['family_member_relation'],
    $data['family_member_phone']

);


// =========================================
// EXECUTE
// =========================================

$success =
    mysqli_stmt_execute($stmt);


// =========================================
// RESPONSE
// =========================================

if ($success) {

    echo json_encode([

        "success" => true,

        "message" =>
            "Donor request submitted"

    ]);

}

else {

    echo json_encode([

        "success" => false,

        "message" =>
            mysqli_error($conn)

    ]);

}


mysqli_stmt_close($stmt);

?>