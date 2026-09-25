<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$donor_id = $data['donor_id'] ?? null;

if (!$donor_id) {

    echo json_encode([
        "success" => false,
        "message" => "Donor ID missing"
    ]);

    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE donors
     SET is_seen = 
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $donor_id
);

if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Donor request marked as seen"
    ]);

}
else {

    echo json_encode([
        "success" => false,
        "message" => "Failed to mark donor request as seen"
    ]);

}

?>