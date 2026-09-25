<?php

header("Content-Type: application/json");

include("../db.php");


// =====================================
// GET JSON DATA
// =====================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =====================================
// GET USER ID
// =====================================

$user_id =
    $data['user_id'] ?? null;


if(!$user_id){

    echo json_encode([

        "success" => false,

        "message" => "User ID missing"

    ]);

    exit;
}


// =====================================
// MARK APPOINTMENTS AS SEEN
// =====================================

$stmt = mysqli_prepare(

    $conn,

    "UPDATE appointments
     SET user_is_seen = 1
     WHERE user_id = ?"

);


mysqli_stmt_bind_param(

    $stmt,

    "i",

    $user_id

);


// =====================================
// EXECUTE
// =====================================

if(mysqli_stmt_execute($stmt)){

    echo json_encode([

        "success" => true,

        "message" =>
            "Appointments marked as seen"

    ]);

}
else{

    echo json_encode([

        "success" => false,

        "message" =>
            "Failed to mark appointments as seen"

    ]);

}

?>