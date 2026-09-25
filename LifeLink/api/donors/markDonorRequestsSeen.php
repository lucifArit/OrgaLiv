<?php

header("Content-Type: application/json");

include("../db.php");


$data = json_decode(
    file_get_contents("php://input"),
    true
);


$hospital_id =
    $data['hospital_id'] ?? null;


if (!$hospital_id) {

    echo json_encode([
        "success" => false,
        "message" => "Hospital ID missing"
    ]);

    exit;
}


/*
    0 = UNSEEN
    1 = SEEN

    When hospital opens Donor Requests,
    all donor requests belonging to that
    hospital are marked as seen.
*/

$stmt = mysqli_prepare(
    $conn,
    "UPDATE donors
     SET is_seen = 1
     WHERE hospital_id = ?"
);


if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" => "Database prepare failed"
    ]);

    exit;
}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $hospital_id
);


if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Donor requests marked as seen"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Failed to mark donor requests as seen"
    ]);

}


mysqli_stmt_close($stmt);

?>