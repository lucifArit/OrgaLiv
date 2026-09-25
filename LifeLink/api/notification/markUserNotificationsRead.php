
<?php

header("Content-Type: application/json");

include("../db.php");


$data = json_decode(

    file_get_contents("php://input"),

    true
);


// =========================
// VALIDATION
// =========================

if(

    !isset($data["user_id"])

){

    echo json_encode([

        "success" => false,

        "message" => "User ID missing"
    ]);

    exit;
}


$user_id =
    $data["user_id"];


// =========================
// UPDATE
// =========================

$sql = "

UPDATE notifications

SET status='read'

WHERE user_id=?

";


$stmt = mysqli_prepare(

    $conn,

    $sql
);


mysqli_stmt_bind_param(

    $stmt,

    "i",

    $user_id
);


$success =
    mysqli_stmt_execute($stmt);


// =========================
// RESPONSE
// =========================

echo json_encode([

    "success" => $success
]);

?>

