<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'] ?? null;
$organ_id = $data['organ_id'] ?? null;

if (!$user_id || !$organ_id) {
    echo json_encode([
        "success" => false,
        "requested" => false,
        "message" => "User ID or Organ ID missing"
    ]);
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, status
     FROM requests
     WHERE user_id = ?
       AND organ_id = ?
     ORDER BY id DESC
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $user_id,
    $organ_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {

    $request = mysqli_fetch_assoc($result);

    if ($request['status'] === 'rejected') {

        echo json_encode([
            "success" => true,
            "requested" => false,
            "status" => "rejected"
        ]);

    } else {

        echo json_encode([
            "success" => true,
            "requested" => true,
            "status" => $request['status']
        ]);
    }

} else {

    echo json_encode([
        "success" => true,
        "requested" => false,
        "status" => null
    ]);
}

?>