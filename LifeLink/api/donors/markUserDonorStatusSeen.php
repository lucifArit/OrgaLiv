<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$user_id = $data['user_id'] ?? null;

if (!$user_id) {

    echo json_encode([
        "success" => false,
        "message" => "User ID missing"
    ]);

    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE donors
     SET user_is_seen = 1
     WHERE user_id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);

if (mysqli_stmt_execute($stmt)) {

    echo json_encode([
        "success" => true,
        "message" => "Donor status marked as seen"
    ]);

}
else {

    echo json_encode([
        "success" => false,
        "message" => "Failed to mark donor status as seen"
    ]);

}

?>