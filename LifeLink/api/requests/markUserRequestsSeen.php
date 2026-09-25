<?php

header("Content-Type: application/json");

include("../db.php");


// =========================================
// GET USER ID
// =========================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$user_id =
    $data["user_id"] ?? null;


// =========================================
// VALIDATION
// =========================================

if (!$user_id) {

    echo json_encode([
        "success" => false,
        "message" => "User ID missing"
    ]);

    exit;
}


// =========================================
// MARK REQUESTS AS SEEN
// =========================================

$sql = "

    UPDATE requests

    SET user_is_seen = 1

    WHERE user_id = ?

";


$stmt =
    mysqli_prepare(
        $conn,
        $sql
    );


if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);


$success =
    mysqli_stmt_execute(
        $stmt
    );


// =========================================
// RESPONSE
// =========================================

echo json_encode([

    "success" => $success

]);

?>