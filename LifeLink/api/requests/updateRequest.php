
<?php

header("Content-Type: application/json");

ini_set('display_errors', 1);
error_reporting(E_ALL);

include("../db.php");


// =========================
// GET JSON
// =========================

$data = json_decode(

    file_get_contents("php://input"),

    true
);


// =========================
// VALIDATION
// =========================

if(

    !isset($data["request_id"])

    ||

    !isset($data["status"])

){

    echo json_encode([

        "success" => false,

        "message" => "Missing request_id or status"
    ]);

    exit;
}


$request_id = $data["request_id"];

$status = $data["status"];


// =========================
// UPDATE REQUEST
// =========================

$sql = "

UPDATE requests

SET status=?,
    user_is_seen=0

WHERE id=?

";


$stmt = mysqli_prepare(
    $conn,
    $sql
);


if(!$stmt){

    echo json_encode([

        "success" => false,

        "message" => mysqli_error($conn)
    ]);

    exit;
}


mysqli_stmt_bind_param(

    $stmt,

    "si",

    $status,
    $request_id
);


$success =
    mysqli_stmt_execute($stmt);


// =========================
// IF APPROVED
// =========================

if(

    $success

    &&

    $status == "approved"

){

    // GET REQUEST

    $getRequest = "

    SELECT *

    FROM requests

    WHERE id=?

    ";


    $stmt2 = mysqli_prepare(
        $conn,
        $getRequest
    );


    mysqli_stmt_bind_param(

        $stmt2,

        "i",

        $request_id
    );


    mysqli_stmt_execute($stmt2);

    $result2 =
        mysqli_stmt_get_result($stmt2);


    $request =
        mysqli_fetch_assoc($result2);


    // USER NOTIFICATION

    $message =

        "Your organ request has been approved by the hospital.";


    $type =
        "organ_approved";


    $notifStatus =
        "unread";


    $insertNotification = "

    INSERT INTO notifications (

        user_id,
        type,
        message,
        status

    )

    VALUES (

        ?, ?, ?, ?

    )

    ";


    $stmt3 = mysqli_prepare(
        $conn,
        $insertNotification
    );


    mysqli_stmt_bind_param(

        $stmt3,

        "isss",

        $request["user_id"],
        $type,
        $message,
        $notifStatus
    );


    mysqli_stmt_execute($stmt3);
}


// =========================
// RESPONSE
// =========================

echo json_encode([

    "success" => $success
]);

?>

