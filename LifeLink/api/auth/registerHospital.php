<?php

header("Content-Type: application/json");

include("../db.php");


// GET JSON DATA

$data = json_decode(

    file_get_contents("php://input"),

    true
);


// FORM DATA

$name =
    $data["name"];

$email =
    $data["email"];

$password =
    $data["password"];

$phone =
    $data["phone"];

$city =
    $data["city"];

$address =
    $data["address"];

$location_link =
 $data['location_link'];

$description =
    $data["description"];


// CHECK EXISTING EMAIL

$checkSql = "

SELECT *

FROM hospitals

WHERE email = ?
";


$checkStmt =
    mysqli_prepare(
        $conn,
        $checkSql
    );

mysqli_stmt_bind_param(

    $checkStmt,

    "s",

    $email
);

mysqli_stmt_execute(
    $checkStmt
);

$checkResult =
    mysqli_stmt_get_result(
        $checkStmt
    );


// EMAIL EXISTS

if (

    mysqli_num_rows(
        $checkResult
    ) > 0

) {

    echo json_encode([

        "success" => false,

        "message" =>
        "Hospital already exists"
    ]);

    exit;
}


// HASH PASSWORD

$hashedPassword =

    password_hash(

        $password,

        PASSWORD_DEFAULT
    );


// INSERT QUERY

$sql = "

INSERT INTO hospitals (

    name,
    email,
    password,
    phone,
    city,
    address,
    location_link,
    description,
    verified,
    can_collect

)

VALUES (

    ?, ?, ?, ?, ?, ?, ?, ?, 1, 1
)
";


$stmt =
    mysqli_prepare(
        $conn,
        $sql
    );

mysqli_stmt_bind_param(

    $stmt,

    "ssssssss",

    $name,
    $email,
    $hashedPassword,
    $phone,
    $city,
    $address,
    $location_link,
    $description
);


// EXECUTE

$success =
    mysqli_stmt_execute(
        $stmt
    );


// RESPONSE

if ($success) {

    echo json_encode([

        "success" => true,

        "message" =>
        "Hospital registered successfully"
    ]);
}

else {

    echo json_encode([

        "success" => false,

        "message" =>
        "Registration failed"
    ]);
}