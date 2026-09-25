<?php

header("Content-Type: application/json");

include("../db.php");

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =========================================
// STOP IF INVALID REQUEST
// =========================================

if (!$data) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request"
    ]);

    exit;
}


// =========================================
// GET INPUTS
// =========================================

$email = $data["email"];
$password = $data["password"];


// =========================================
// CHECK USERS TABLE
// =========================================

$sql = "SELECT * FROM users WHERE email=?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);


// USER FOUND

if ($user) {

    if (

        password_verify(
            $password,
            $user["password"]
        )

    ) {

        echo json_encode([

            "success" => true,

            "user" => [

                "id" => $user["id"],
                "name" => $user["name"],
                "email" => $user["email"],
                "type" => "user",
                "city" => $user["city"],
                "phone" => $user["phone"],
                "bloodGroup" => $user["blood_group"],
                "age" => $user["age"]
            ]
        ]);

        exit;
    }

    else {

        echo json_encode([

            "success" => false,

            "message" => "Invalid password"
        ]);

        exit;
    }
}


// =========================================
// CHECK HOSPITALS TABLE
// =========================================

$sql = "SELECT * FROM hospitals WHERE email=?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$hospital = mysqli_fetch_assoc($result);


// HOSPITAL FOUND

if ($hospital) {

    if (

        password_verify(
            $password,
            $hospital["password"]
        )

    ) {

        echo json_encode([

            "success" => true,

            "user" => [

                "id" => $hospital["id"],
                "name" => $hospital["name"],
                "email" => $hospital["email"],
                "type" => "hospital",
                "city" => $hospital["city"],
                "phone" => $hospital["phone"],
                "address" => $hospital["address"]
            ]
        ]);

        exit;
    }

    else {

        echo json_encode([

            "success" => false,

            "message" => "Invalid password"
        ]);

        exit;
    }
}


// =========================================
// NO ACCOUNT FOUND
// =========================================

echo json_encode([

    "success" => false,

    "message" => "User not found"
]);