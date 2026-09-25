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
        "count" => 0,
        "message" => "Hospital ID missing"
    ]);

    exit;
}


$sql = "
    SELECT COUNT(*) AS total
    FROM requests
    WHERE hospital_id = ?
    AND hospital_is_seen = 0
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
    $hospital_id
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


echo json_encode([
    "success" => true,
    "count" => $count
]);

?>