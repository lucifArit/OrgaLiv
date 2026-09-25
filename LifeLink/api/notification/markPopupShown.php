<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(

    file_get_contents("php://input"),

    true
);

$id = $data["notification_id"] ?? 0;

if(!$id){

    echo json_encode([
        "success"=>false
    ]);

    exit;
}

$stmt = mysqli_prepare(

    $conn,

    "

    UPDATE notifications

    SET popup_shown=1

    WHERE id=?

    "
);

mysqli_stmt_bind_param(

    $stmt,

    "i",

    $id
);

$success = mysqli_stmt_execute($stmt);

echo json_encode([

    "success"=>$success
]);