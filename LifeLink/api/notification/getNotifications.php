
<?php

header("Content-Type: application/json");

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "lifelink_db"
);


// =========================================
// CONNECTION CHECK
// =========================================

if(!$conn){

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit;
}


// =========================================
// VALIDATION
// =========================================

if(!isset($_GET['hospital_id'])){

    echo json_encode([
        "success" => false,
        "message" => "Hospital ID missing"
    ]);

    exit;
}


$hospital_id = $_GET['hospital_id'];


// =========================================
// GET NOTIFICATIONS
// =========================================

$stmt = mysqli_prepare(

    $conn,

    "SELECT * FROM notifications
     WHERE hospital_id = ?
     ORDER BY id DESC"

);


mysqli_stmt_bind_param(

    $stmt,

    "i",

    $hospital_id
);


mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


$notifications = [];

while($row = mysqli_fetch_assoc($result)){

    $notifications[] = $row;
}


// =========================================
// RESPONSE
// =========================================

echo json_encode([

    "success" => true,

    "notifications" => $notifications

]);

?>
