<?php

header("Content-Type: application/json");

ini_set('display_errors', 1);
error_reporting(E_ALL);

include("../db.php");


// =========================================
// READ REQUEST DATA
// =========================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =========================================
// VALIDATE ORGAN ID
// =========================================

if (
    !isset($data["organ_id"])
    ||
    empty($data["organ_id"])
) {

    echo json_encode([
        "success" => false,
        "message" => "Missing organ_id"
    ]);

    exit;
}


$organ_id = intval(
    $data["organ_id"]
);


// =========================================
// CHECK ORGAN EXISTS
// =========================================

$checkSql = "
    SELECT id, status
    FROM organs
    WHERE id = ?
";

$checkStmt = mysqli_prepare(
    $conn,
    $checkSql
);


if (!$checkStmt) {

    echo json_encode([
        "success" => false,
        "message" =>
            "Unable to prepare organ check: "
            . mysqli_error($conn)
    ]);

    exit;
}


mysqli_stmt_bind_param(
    $checkStmt,
    "i",
    $organ_id
);


mysqli_stmt_execute(
    $checkStmt
);


$checkResult =
    mysqli_stmt_get_result(
        $checkStmt
    );


if (
    !$checkResult
    ||
    mysqli_num_rows($checkResult) === 0
) {

    echo json_encode([
        "success" => false,
        "message" =>
            "Organ not found for organ_id: "
            . $organ_id
    ]);

    exit;
}


$organ =
    mysqli_fetch_assoc(
        $checkResult
    );


// =========================================
// PREVENT DUPLICATE TRANSPLANT
// =========================================

if (
    $organ["status"]
    ===
    "transplanted"
) {

    echo json_encode([
        "success" => true,
        "message" =>
            "Organ is already marked as transplanted."
    ]);

    exit;
}


// =========================================
// ONLY BOOKED ORGAN CAN BE TRANSPLANTED
// =========================================

if (
    $organ["status"]
    !==
    "booked"
) {

    echo json_encode([
        "success" => false,
        "message" =>
            "Organ cannot be transplanted because its current status is: "
            . $organ["status"]
    ]);

    exit;
}


// =========================================
// UPDATE ORGAN STATUS
// =========================================

$sql = "
    UPDATE organs
    SET status = ?
    WHERE id = ?
";

$stmt = mysqli_prepare(
    $conn,
    $sql
);


if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" =>
            "Unable to prepare transplant update: "
            . mysqli_error($conn)
    ]);

    exit;
}


$newStatus =
    "transplanted";


mysqli_stmt_bind_param(
    $stmt,
    "si",
    $newStatus,
    $organ_id
);


$success =
    mysqli_stmt_execute(
        $stmt
    );


// =========================================
// CHECK UPDATE RESULT
// =========================================

if (!$success) {

    echo json_encode([
        "success" => false,
        "message" =>
            "Database error while marking organ as transplanted: "
            . mysqli_stmt_error($stmt)
    ]);

    exit;
}


// =========================================
// VERIFY UPDATE
// =========================================

if (
    mysqli_stmt_affected_rows($stmt)
    <=
    0
) {

    echo json_encode([
        "success" => false,
        "message" =>
            "Organ status was not updated."
    ]);

    exit;
}


// =========================================
// SUCCESS
// =========================================

echo json_encode([
    "success" => true,
    "message" =>
        "Organ marked as transplanted successfully."
]);

?>