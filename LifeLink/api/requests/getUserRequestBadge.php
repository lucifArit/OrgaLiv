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
        "count" => 0,
        "message" => "User ID missing"
    ]);

    exit;
}


// =========================================
// COUNT UNSEEN REQUEST UPDATES
// =========================================

$sql = "

    SELECT COUNT(*) AS total

    FROM requests

    WHERE user_id = ?

    AND user_is_seen = 0

";

$stmt =
    mysqli_prepare(
        $conn,
        $sql
    );


if (!$stmt) {

    echo json_encode([
        "success" => false,
        "count" => 0,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);


mysqli_stmt_execute(
    $stmt
);


$result =
    mysqli_stmt_get_result(
        $stmt
    );


$row =
    mysqli_fetch_assoc(
        $result
    );


$count =
    (int)($row["total"] ?? 0);


// =========================================
// RESPONSE
// =========================================

echo json_encode([

    "success" => true,

    "count" => $count

]);

?>