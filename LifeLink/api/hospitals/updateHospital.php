<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(

    file_get_contents("php://input"),

    true
);


// DATA

$id =
    $data["id"];

$name =
    $data["name"];

$city =
    $data["city"];

$address =
    $data["address"];

$phone =
    $data["phone"];

$email =
    $data["email"];

$verified =
    $data["verified"];

$can_collect =
    $data["can_collect"];


// QUERY

$sql = "

UPDATE hospitals

SET

    name = ?,
    city = ?,
    address = ?,
    phone = ?,
    email = ?,
    verified = ?,
    can_collect = ?

WHERE id = ?
";

$stmt =
    mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(

    $stmt,

    "sssssiii",

    $name,
    $city,
    $address,
    $phone,
    $email,
    $verified,
    $can_collect,
    $id
);


// EXECUTE

$success =
    mysqli_stmt_execute($stmt);


// RESPONSE

if ($success) {

    echo json_encode([

        "success" => true,

        "message" =>
        "Hospital updated"
    ]);

}

else {

    echo json_encode([

        "success" => false,

        "message" =>
        "Update failed"
    ]);
}