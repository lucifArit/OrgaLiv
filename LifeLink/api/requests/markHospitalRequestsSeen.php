<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$hospital_id =
    $data["hospital_id"] ?? null;

if (!$hospital_id) {

    echo json_encode([
        "success" => false,
        "message" => "Hospital ID missing"
    ]);

    exit;
}


$sql = "
    UPDATE requests
    SET hospital_is_seen = 1
    WHERE hospital_id = ?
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
    $hospital_id
);


$success =
    mysqli_stmt_execute(
        $stmt
    );


echo json_encode([
    "success" => $success
]);

?>