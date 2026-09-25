<?php

header("Content-Type: application/json");

include("../db.php");

$type = $_GET["type"] ?? "";
$id = $_GET["id"] ?? 0;

if(!$type || !$id){

    echo json_encode([
        "success" => false
    ]);

    exit;
}

if($type === "user"){

    $sql = "

    SELECT *

    FROM notifications

    WHERE user_id=?

    AND popup_shown=0

    ORDER BY id DESC

    LIMIT 1

    ";

} else {

    $sql = "

    SELECT *

    FROM notifications

    WHERE hospital_id=?

    AND popup_shown=0

    ORDER BY id DESC

    LIMIT 1

    ";

}

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(

    $stmt,

    "i",

    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$notification = mysqli_fetch_assoc($result);

echo json_encode([

    "success" => true,

    "notification" => $notification
]);