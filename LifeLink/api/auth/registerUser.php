<?php

header("Content-Type: application/json");

include("../db.php");


// =========================================
// GET JSON DATA
// =========================================

$data = json_decode(
    file_get_contents("php://input"),
    true
);


// =========================================
// CHECK JSON DATA
// =========================================

if (!$data || !is_array($data)) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid form data"
    ]);

    exit;
}


// =========================================
// EXTRACT DATA
// =========================================

$name =
    trim($data['name'] ?? '');

$age =
    trim((string)($data['age'] ?? ''));

$email =
    trim($data['email'] ?? '');

$phone =
    trim($data['phone'] ?? '');

$city =
    trim($data['city'] ?? '');

$blood_group =
    trim($data['blood_group'] ?? '');

$password =
    $data['password'] ?? '';


// =========================================
// CHECK EMPTY FIELDS
// =========================================

if (

    $name === '' ||
    $age === '' ||
    $email === '' ||
    $phone === '' ||
    $city === '' ||
    $blood_group === '' ||
    $password === ''

) {

    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);

    exit;
}


// =========================================
// NAME VALIDATION
// Letters, spaces, apostrophe, dot and hyphen
// =========================================

if (
    !preg_match(
        "/^[\p{L}]+(?:[ .'-][\p{L}]+)*$/u",
        $name
    )
) {

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid full name"
    ]);

    exit;
}


// =========================================
// AGE VALIDATION
// Must be a whole number between 18 and 70
// =========================================

if (
    !ctype_digit($age) ||
    (int)$age < 18 ||
    (int)$age > 70
) {

    echo json_encode([
        "success" => false,
        "message" => "Age must be between 18 and 70 years"
    ]);

    exit;
}

$age = (int)$age;


// =========================================
// EMAIL VALIDATION
// =========================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address"
    ]);

    exit;
}


// =========================================
// PHONE VALIDATION
// Exactly 10 digits
// =========================================

if (
    !preg_match(
        "/^[0-9]{10}$/",
        $phone
    )
) {

    echo json_encode([
        "success" => false,
        "message" => "Phone number must be exactly 10 digits"
    ]);

    exit;
}


// =========================================
// CITY VALIDATION
// =========================================

if (
    !preg_match(
        "/^[\p{L} .'-]+$/u",
        $city
    )
) {

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid city name"
    ]);

    exit;
}


// =========================================
// BLOOD GROUP VALIDATION
// =========================================

$allowedBloodGroups = [
    "O+",
    "O-",
    "A+",
    "A-",
    "B+",
    "B-",
    "AB+",
    "AB-"
];


if (
    !in_array(
        $blood_group,
        $allowedBloodGroups,
        true
    )
) {

    echo json_encode([
        "success" => false,
        "message" => "Please select a valid blood group"
    ]);

    exit;
}


// =========================================
// PASSWORD VALIDATION
// Minimum 6 characters
// =========================================

if (strlen($password) < 6) {

    echo json_encode([
        "success" => false,
        "message" => "Password must be at least 6 characters"
    ]);

    exit;
}


// =========================================
// CHECK EMAIL EXISTS
// =========================================

$checkSql = "
    SELECT id
    FROM users
    WHERE email = ?
    LIMIT 1
";


$checkStmt =
    mysqli_prepare(
        $conn,
        $checkSql
    );


if (!$checkStmt) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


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


if (
    mysqli_num_rows(
        $checkResult
    ) > 0
) {

    echo json_encode([
        "success" => false,
        "message" => "Email already exists"
    ]);

    exit;
}


mysqli_stmt_close(
    $checkStmt
);


// =========================================
// CHECK PHONE EXISTS
// =========================================

$phoneCheckSql = "
    SELECT id
    FROM users
    WHERE phone = ?
    LIMIT 1
";


$phoneCheckStmt =
    mysqli_prepare(
        $conn,
        $phoneCheckSql
    );


if (!$phoneCheckStmt) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


mysqli_stmt_bind_param(
    $phoneCheckStmt,
    "s",
    $phone
);


mysqli_stmt_execute(
    $phoneCheckStmt
);


$phoneCheckResult =
    mysqli_stmt_get_result(
        $phoneCheckStmt
    );


if (
    mysqli_num_rows(
        $phoneCheckResult
    ) > 0
) {

    echo json_encode([
        "success" => false,
        "message" => "Phone number already exists"
    ]);

    exit;
}


mysqli_stmt_close(
    $phoneCheckStmt
);


// =========================================
// HASH PASSWORD
// =========================================

$hashedPassword =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );


// =========================================
// INSERT USER
// =========================================

$sql = "
    INSERT INTO users (
        name,
        age,
        email,
        phone,
        city,
        blood_group,
        password,
        type
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
";


$stmt =
    mysqli_prepare(
        $conn,
        $sql
    );


// =========================================
// CHECK SQL PREPARATION
// =========================================

if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}


// =========================================
// USER TYPE
// =========================================

$type = "user";


// =========================================
// BIND PARAMETERS
// =========================================

mysqli_stmt_bind_param(
    $stmt,
    "sissssss",
    $name,
    $age,
    $email,
    $phone,
    $city,
    $blood_group,
    $hashedPassword,
    $type
);


// =========================================
// EXECUTE
// =========================================

$success =
    mysqli_stmt_execute(
        $stmt
    );


// =========================================
// RESPONSE
// =========================================

if ($success) {

    echo json_encode([
        "success" => true,
        "message" => "Registration successful"
    ]);

}

else {

    echo json_encode([
        "success" => false,
        "message" => mysqli_stmt_error($stmt)
    ]);
}


mysqli_stmt_close(
    $stmt
);

?>