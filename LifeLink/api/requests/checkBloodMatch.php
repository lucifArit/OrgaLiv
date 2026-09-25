<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'] ?? null;
$organ_id = $data['organ_id'] ?? null;

if (!$user_id || !$organ_id) {

    echo json_encode([
        "success" => false,
        "matched" => false,
        "message" => "User ID or Organ ID missing"
    ]);

    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        u.blood_group AS user_blood_group,
        o.blood_group AS organ_blood_group
     FROM users u
     JOIN organs o ON o.id = ?
     WHERE u.id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $organ_id,
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {

    echo json_encode([
        "success" => false,
        "matched" => false,
        "message" => "User or organ not found"
    ]);

    exit;
}

$row = mysqli_fetch_assoc($result);

$userBlood =
    strtoupper(trim($row['user_blood_group']));

$organBlood =
    strtoupper(trim($row['organ_blood_group']));

$matched =
    ($userBlood === $organBlood);

echo json_encode([
    "success" => true,
    "matched" => $matched,
    "user_blood_group" => $userBlood,
    "organ_blood_group" => $organBlood
]);

?>